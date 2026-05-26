"""
ESP32 -> Flask bridge for smart inventory sync.

Flow:
1) ESP32 posts raw shelf weights to this Flask service.
2) Bridge computes stock per shelf (if missing) using configured unit weights.
3) Bridge forwards a normalized payload to CodeIgniter /api/shelf.
4) Bridge stores local event history in SQLite for observability.

Install:
    pip install -r requirements-smart-inventory.txt

Run:
    python smart_inventory_bridge.py
"""

from __future__ import annotations

import hashlib
import json
import logging
import os
import sqlite3
import time
import uuid
from contextlib import contextmanager
from datetime import datetime, timezone
from pathlib import Path
from typing import Any, Dict, Generator, List, Optional

import requests
from flask import Flask, jsonify, request

BASE_DIR = Path(__file__).resolve().parent
DB_PATH = BASE_DIR / "smart_inventory_bridge.db"

CI_SHELF_ENDPOINT = os.getenv("CI_SHELF_ENDPOINT", "http://localhost/bisdak-iot/public/index.php/api/shelf")
CI_LOADCELL_TOKEN = os.getenv("LOAD_CELL_API_TOKEN", "")
BRIDGE_INGEST_TOKEN = os.getenv("BRIDGE_INGEST_TOKEN", "")

APP_HOST = os.getenv("BRIDGE_HOST", "0.0.0.0")
APP_PORT = int(os.getenv("BRIDGE_PORT", "5000"))
REQUEST_TIMEOUT_SECONDS = float(os.getenv("BRIDGE_TIMEOUT_SECONDS", "6"))

# JSON map: {"1": {"unit_weight_grams": 18.5}, "2": {"unit_weight_grams": 22.0}}
SHELF_MAP_JSON = os.getenv("SHELF_MAP_JSON", "{}")

logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s %(levelname)s %(message)s",
)
log = logging.getLogger("smart_inventory_bridge")

app = Flask(__name__)
session = requests.Session()


def now_utc_iso() -> str:
    return datetime.now(timezone.utc).isoformat()


def parse_shelf_map() -> Dict[str, Dict[str, Any]]:
    try:
        value = json.loads(SHELF_MAP_JSON)
        return value if isinstance(value, dict) else {}
    except Exception:
        return {}


SHELF_MAP = parse_shelf_map()


@contextmanager
def db_conn() -> Generator[sqlite3.Connection, None, None]:
    conn = sqlite3.connect(DB_PATH)
    conn.row_factory = sqlite3.Row
    try:
        yield conn
        conn.commit()
    finally:
        conn.close()


def init_db() -> None:
    with db_conn() as conn:
        conn.execute(
            """
            CREATE TABLE IF NOT EXISTS bridge_events (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                request_id TEXT NOT NULL UNIQUE,
                source_device TEXT,
                payload_hash TEXT,
                status TEXT NOT NULL,
                response_code INTEGER,
                response_body TEXT,
                created_at TEXT NOT NULL,
                forwarded_at TEXT
            )
            """
        )
        conn.execute(
            """
            CREATE TABLE IF NOT EXISTS bridge_latest_shelves (
                platform TEXT PRIMARY KEY,
                weight_grams REAL NOT NULL,
                computed_stock INTEGER NOT NULL,
                source_device TEXT,
                updated_at TEXT NOT NULL
            )
            """
        )


def compute_stock(platform: str, weight_grams: float, provided_stock: Optional[Any]) -> int:
    if provided_stock is not None:
        try:
            return max(0, int(round(float(provided_stock))))
        except Exception:
            pass

    config = SHELF_MAP.get(platform, {})
    unit_weight = float(config.get("unit_weight_grams", 0) or 0)
    if unit_weight <= 0:
        return 0

    return max(0, int(round(weight_grams / unit_weight)))


def require_bridge_token() -> bool:
    if not BRIDGE_INGEST_TOKEN:
        return True

    token = request.headers.get("X-Bridge-Token", "").strip()
    return bool(token) and token == BRIDGE_INGEST_TOKEN


def parse_request_payload() -> Dict[str, Any]:
    body = request.get_json(silent=True)
    if isinstance(body, dict):
        return body

    form_data = request.form.to_dict(flat=True)
    if form_data:
        return form_data

    return {}


def normalize_payload(raw: Dict[str, Any]) -> Dict[str, Any]:
    request_id = str(raw.get("request_id") or uuid.uuid4())
    source_device = str(raw.get("source_device") or raw.get("device_id") or "esp32")

    shelves = raw.get("shelves")
    normalized_shelves: List[Dict[str, Any]] = []

    if isinstance(shelves, list) and shelves:
        for entry in shelves:
            if not isinstance(entry, dict):
                continue
            platform = str(entry.get("platform", "")).strip()
            if platform not in {"1", "2"}:
                continue

            weight = float(entry.get("weight_grams", entry.get("weight", 0)) or 0)
            weight = max(0.0, weight)
            stock = compute_stock(platform, weight, entry.get("computed_stock", entry.get("stock")))

            normalized_shelves.append(
                {
                    "platform": platform,
                    "weight_grams": weight,
                    "computed_stock": stock,
                }
            )
    else:
        for platform in ("1", "2"):
            weight_key = f"shelf{platform}_weight"
            stock_key = f"shelf{platform}_stocks"
            weight = float(raw.get(weight_key, 0) or 0)
            weight = max(0.0, weight)
            stock = compute_stock(platform, weight, raw.get(stock_key))
            normalized_shelves.append(
                {
                    "platform": platform,
                    "weight_grams": weight,
                    "computed_stock": stock,
                }
            )

    shelf_data = {
        "shelf1_weight": 0.0,
        "shelf1_stocks": 0,
        "shelf2_weight": 0.0,
        "shelf2_stocks": 0,
    }

    for shelf in normalized_shelves:
        p = shelf["platform"]
        shelf_data[f"shelf{p}_weight"] = round(float(shelf["weight_grams"]), 3)
        shelf_data[f"shelf{p}_stocks"] = int(shelf["computed_stock"])

    forward_payload = {
        **shelf_data,
        "request_id": request_id,
        "source_device": source_device,
        "shelves": normalized_shelves,
    }

    return forward_payload


def event_exists(request_id: str) -> bool:
    with db_conn() as conn:
        row = conn.execute(
            "SELECT id FROM bridge_events WHERE request_id = ? LIMIT 1",
            (request_id,),
        ).fetchone()
        return row is not None


def insert_event(request_id: str, source_device: str, payload_hash: str) -> None:
    with db_conn() as conn:
        conn.execute(
            """
            INSERT INTO bridge_events (request_id, source_device, payload_hash, status, created_at)
            VALUES (?, ?, ?, ?, ?)
            """,
            (request_id, source_device, payload_hash, "received", now_utc_iso()),
        )


def update_event(request_id: str, status: str, response_code: int, response_body: str) -> None:
    with db_conn() as conn:
        conn.execute(
            """
            UPDATE bridge_events
               SET status = ?,
                   response_code = ?,
                   response_body = ?,
                   forwarded_at = ?
             WHERE request_id = ?
            """,
            (status, response_code, response_body[:2000], now_utc_iso(), request_id),
        )


def persist_latest_shelves(forward_payload: Dict[str, Any]) -> None:
    shelves = forward_payload.get("shelves", [])
    source_device = str(forward_payload.get("source_device", "esp32"))

    with db_conn() as conn:
        for shelf in shelves:
            platform = str(shelf["platform"])
            conn.execute(
                """
                INSERT INTO bridge_latest_shelves (platform, weight_grams, computed_stock, source_device, updated_at)
                VALUES (?, ?, ?, ?, ?)
                ON CONFLICT(platform) DO UPDATE SET
                    weight_grams = excluded.weight_grams,
                    computed_stock = excluded.computed_stock,
                    source_device = excluded.source_device,
                    updated_at = excluded.updated_at
                """,
                (
                    platform,
                    float(shelf["weight_grams"]),
                    int(shelf["computed_stock"]),
                    source_device,
                    now_utc_iso(),
                ),
            )


def forward_to_ci(forward_payload: Dict[str, Any]) -> requests.Response:
    headers = {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-Request-ID": str(forward_payload["request_id"]),
        "X-Source-Device": str(forward_payload.get("source_device") or "esp32"),
    }

    if CI_LOADCELL_TOKEN:
        headers["X-Loadcell-Token"] = CI_LOADCELL_TOKEN

    return session.post(
        CI_SHELF_ENDPOINT,
        json=forward_payload,
        headers=headers,
        timeout=REQUEST_TIMEOUT_SECONDS,
    )


@app.get("/health")
def health():
    return jsonify(
        {
            "status": "ok",
            "timestamp": now_utc_iso(),
            "ci_shelf_endpoint": CI_SHELF_ENDPOINT,
            "shelf_map_platforms": sorted(list(SHELF_MAP.keys())),
        }
    )


@app.get("/latest")
def latest():
    with db_conn() as conn:
        rows = conn.execute(
            "SELECT platform, weight_grams, computed_stock, source_device, updated_at FROM bridge_latest_shelves ORDER BY platform ASC"
        ).fetchall()

    return jsonify(
        {
            "status": "ok",
            "shelves": [dict(r) for r in rows],
        }
    )


@app.post("/api/shelf")
@app.post("/ingest")
def ingest():
    if not require_bridge_token():
        return jsonify({"status": "error", "message": "Unauthorized bridge token"}), 401

    body = parse_request_payload()
    if not isinstance(body, dict) or not body:
        return jsonify({"status": "error", "message": "Invalid payload"}), 400

    forward_payload = normalize_payload(body)
    request_id = str(forward_payload["request_id"])
    source_device = str(forward_payload.get("source_device") or "esp32")

    payload_hash = hashlib.sha256(
        json.dumps(forward_payload, sort_keys=True).encode("utf-8")
    ).hexdigest()

    if event_exists(request_id):
        return jsonify(
            {
                "status": "duplicate",
                "request_id": request_id,
                "message": "Request already processed by bridge",
            }
        )

    insert_event(request_id, source_device, payload_hash)

    try:
        resp = forward_to_ci(forward_payload)
        update_event(request_id, "forwarded", resp.status_code, resp.text)
        persist_latest_shelves(forward_payload)

        return (
            jsonify(
                {
                    "status": "ok",
                    "request_id": request_id,
                    "bridge_forward_status": resp.status_code,
                    "bridge_forward_body": resp.text,
                }
            ),
            200,
        )
    except requests.RequestException as exc:
        update_event(request_id, "failed", 0, str(exc))
        return (
            jsonify(
                {
                    "status": "error",
                    "request_id": request_id,
                    "message": f"Failed to forward to CI endpoint: {exc}",
                }
            ),
            502,
        )


if __name__ == "__main__":
    init_db()
    log.info("Smart inventory bridge starting on %s:%s", APP_HOST, APP_PORT)
    log.info("Forwarding to %s", CI_SHELF_ENDPOINT)
    app.run(host=APP_HOST, port=APP_PORT, debug=False)
