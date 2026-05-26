"""
Arduino Barcode Scanner → PHP API Bridge
-----------------------------------------
Reads barcodes from Arduino via serial port and pushes them
directly to the CodeIgniter 4 backend via HTTP POST.

Requirements:
    pip install pyserial requests

Usage:
    python scanner.py
"""

import serial
import requests
import time
import logging
import sys
from datetime import datetime

# ─── Configuration ────────────────────────────────────────────────────────────

SERIAL_PORT  = 'COM5'        # Change to your Arduino port (Linux: '/dev/ttyUSB0')
BAUD_RATE    = 9600
READ_TIMEOUT = 1             # seconds

# Base URL of your CodeIgniter app (no trailing slash)
BASE_URL     = 'http://localhost:8080'

# Shared secret — must match SCANNER_TOKEN in your .env file
SCANNER_TOKEN = 'b3af13791d254f180d4be469f4f21d1a81ce8334d8ab76d4827d0ef6a57938ab'

# How long (seconds) to wait between retrying a failed HTTP request
RETRY_DELAY  = 2
MAX_RETRIES  = 3

# ─── Logging setup ────────────────────────────────────────────────────────────

logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s  %(levelname)-8s  %(message)s',
    datefmt='%H:%M:%S',
    handlers=[
        logging.StreamHandler(sys.stdout),
        logging.FileHandler('scanner.log', encoding='utf-8'),
    ]
)
log = logging.getLogger(__name__)

# ─── HTTP session (keep-alive for performance) ────────────────────────────────

session = requests.Session()
session.headers.update({
    'Content-Type':  'application/json',
    'Accept':        'application/json',
    'X-Scanner-Token': SCANNER_TOKEN,
})


def push_barcode(barcode: str) -> bool:
    """
    POST the barcode to /barcode/queue and return True on success.
    Retries up to MAX_RETRIES times on network/server errors.
    """
    url     = f'{BASE_URL}/barcode/queue'
    payload = {'barcode': barcode}

    for attempt in range(1, MAX_RETRIES + 1):
        try:
            resp = session.post(url, json=payload, timeout=5)

            if resp.status_code == 200:
                data = resp.json()
                log.info(f'✔  Queued "{barcode}" → {data.get("message", "OK")}')
                return True

            elif resp.status_code == 404:
                log.warning(f'✘  Product not found for barcode "{barcode}"')
                return False

            elif resp.status_code == 400:
                log.warning(f'✘  Invalid barcode "{barcode}": {resp.json().get("message")}')
                return False

            elif resp.status_code == 401:
                log.error('✘  Unauthorized — check SCANNER_TOKEN in scanner.py and .env')
                return False

            else:
                log.warning(f'Attempt {attempt}: unexpected status {resp.status_code}')

        except requests.exceptions.ConnectionError:
            log.warning(f'Attempt {attempt}: cannot reach {BASE_URL} — is the server running?')

        except requests.exceptions.Timeout:
            log.warning(f'Attempt {attempt}: request timed out')

        except Exception as e:
            log.error(f'Attempt {attempt}: unexpected error — {e}')

        if attempt < MAX_RETRIES:
            time.sleep(RETRY_DELAY)

    log.error(f'Failed to push barcode "{barcode}" after {MAX_RETRIES} attempts')
    return False


def main():
    log.info(f'Opening serial port {SERIAL_PORT} at {BAUD_RATE} baud…')

    try:
        ser = serial.Serial(SERIAL_PORT, BAUD_RATE, timeout=READ_TIMEOUT)
    except serial.SerialException as e:
        log.critical(f'Cannot open serial port: {e}')
        sys.exit(1)

    log.info('Scanner ready — waiting for barcodes…')
    log.info(f'Pushing to: {BASE_URL}/barcode/queue')

    try:
        while True:
            raw = ser.readline()
            if not raw:
                continue  # timeout, no data

            line = raw.decode(errors='ignore').strip()

            if not line.startswith('BARCODE:'):
                continue  # ignore debug/other output from Arduino

            barcode = line.removeprefix('BARCODE:').strip()

            if not barcode:
                log.debug('Empty barcode received, skipping')
                continue

            log.info(f'Scanned: {barcode}')
            push_barcode(barcode)

    except KeyboardInterrupt:
        log.info('Stopped by user')
    finally:
        ser.close()
        log.info('Serial port closed')


if __name__ == '__main__':
    main()