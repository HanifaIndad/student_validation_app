<?php

namespace App\Controllers\Admin;

use App\Models\ShelfReadingModel;
use App\Models\ProductModel;
use App\Controllers\BaseController;

class Api extends BaseController
{
    public function shelf()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405)->setBody('Method Not Allowed');
        }

        $authResult = $this->authorizeIngestRequest();
        if (!$authResult['ok']) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => $authResult['message'],
            ]);
        }

        $parsed = $this->parseShelfPayload();
        if (!$parsed['ok']) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => $parsed['message'],
            ]);
        }

        $model = new ShelfReadingModel();
        $previous = $model->getLatest();

        $data = $parsed['data'];
        $requestId = $parsed['request_id'];
        $sourceDevice = $parsed['source_device'];

        $db = \Config\Database::connect();
        $eventId = null;

        if ($requestId !== null && $db->tableExists('sensor_sync_events')) {
            $existing = $db->table('sensor_sync_events')
                ->select('id, status, created_at')
                ->where('request_id', $requestId)
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($existing) {
                return $this->response->setStatusCode(200)->setJSON([
                    'status' => 'duplicate',
                    'message' => 'Request already processed',
                    'request_id' => $requestId,
                    'event_status' => $existing['status'] ?? 'processed',
                    'event_created_at' => $existing['created_at'] ?? null,
                ]);
            }

            $inserted = $db->table('sensor_sync_events')->insert([
                'request_id' => $requestId,
                'source_device' => $sourceDevice,
                'payload_hash' => hash('sha256', json_encode($data)),
                'status' => 'received',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($inserted) {
                $eventId = (int) $db->insertID();
            }
        }

        if ($model->insert($data)) {
            $this->applyAutoRestock($previous, $data, $requestId, $sourceDevice);

            if ($eventId !== null) {
                $db->table('sensor_sync_events')
                    ->where('id', $eventId)
                    ->update([
                        'status' => 'processed',
                        'processed_at' => date('Y-m-d H:i:s'),
                    ]);
            }

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'ok',
                'request_id' => $requestId,
            ]);
        }

        if ($eventId !== null) {
            $db->table('sensor_sync_events')
                ->where('id', $eventId)
                ->update([
                    'status' => 'failed',
                    'processed_at' => date('Y-m-d H:i:s'),
                ]);
        }

        return $this->response->setStatusCode(500)->setJSON([
            'status' => 'error',
            'message' => 'DB Error',
            'request_id' => $requestId,
        ]);
    }

    // Called by dashboard via fetch() to get live data as JSON
    public function latest()
    {
        $model  = new ShelfReadingModel();
        $latest = $model->getLatest();

        return $this->response->setJSON($latest ?? []);
    }

    /**
     * Sync product stock to the latest load-cell computed quantity.
     * If item is removed from platform, stock becomes 0.
     */
    private function applyAutoRestock(?array $previous, array $current, ?string $requestId = null, ?string $sourceDevice = null): void
    {
        $db = \Config\Database::connect();
        $productModel = new ProductModel();
        $systemUserId = $this->resolveSystemUserId();

        if ($systemUserId < 1) {
            log_message('error', 'Auto load-cell restock skipped: no valid system user found for restock log foreign key.');
            return;
        }

        foreach (['1', '2'] as $platform) {
            $resolvedProduct = $this->resolvePlatformProduct($platform);
            if (!$resolvedProduct) {
                continue;
            }

            $currentWeight = (float) ($current['shelf' . $platform . '_weight'] ?? 0);
            $platformKey = $platform;

            try {
                $db->transBegin();

                $lockedProduct = $db->query(
                    'SELECT product_id, stock, low_stock_alert, unit_weight_grams, weight_tolerance_percent FROM products WHERE product_id = ? FOR UPDATE',
                    [(int) $resolvedProduct['product_id']]
                )->getRowArray();

                if (!$lockedProduct) {
                    throw new \RuntimeException('Mapped product not found while syncing stock.');
                }

                $unitWeight = isset($lockedProduct['unit_weight_grams']) ? (float) $lockedProduct['unit_weight_grams'] : 0.0;
                if ($unitWeight <= 0) {
                    $db->transRollback();
                    continue;
                }

                $currentQty = $this->computeQuantityFromWeight($lockedProduct, $currentWeight);
                $oldStock = (int) ($lockedProduct['stock'] ?? 0);
                $newStock = max(0, $currentQty);
                $deltaQty = $newStock - $oldStock;

                if ($deltaQty === 0) {
                    $db->transCommit();
                    continue;
                }

                $newStatus = $productModel->getStockStatus($newStock, (int) ($lockedProduct['low_stock_alert'] ?? 0));

                $updated = $db->table('products')
                    ->where('product_id', (int) $lockedProduct['product_id'])
                    ->update([
                        'stock' => $newStock,
                        'status' => $newStatus,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                if ($updated === false) {
                    throw new \RuntimeException('Failed to update product stock.');
                }

                if ($db->tableExists('product_stock_batches')) {
                    $this->applyBatchDelta(
                        $db,
                        (int) $lockedProduct['product_id'],
                        (int) $deltaQty,
                        $platformKey,
                        (int) $oldStock
                    );
                }

                $inserted = $db->table('restock_logs')->insert([
                    'product_id' => (int) $lockedProduct['product_id'],
                    'user_id' => $systemUserId,
                    'quantity' => $deltaQty,
                    'old_stock' => $oldStock,
                    'new_stock' => $newStock,
                    'notes' => 'Auto restock via shelf load-cell',
                    'restock_source' => 'load_cell',
                    'measured_weight_grams' => round($currentWeight, 3),
                    'unit_weight_grams' => round((float) ($lockedProduct['unit_weight_grams'] ?? 0), 3),
                    'tolerance_percent' => round((float) ($lockedProduct['weight_tolerance_percent'] ?? 3.0), 2),
                    'computed_quantity' => $currentQty,
                    'load_cell_platform' => $platformKey,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                if ($inserted === false) {
                    throw new \RuntimeException('Failed to insert restock log.');
                }

                if ($deltaQty < 0 && $db->tableExists('inferred_sales_logs')) {
                    $db->table('inferred_sales_logs')->insert([
                        'product_id' => (int) $lockedProduct['product_id'],
                        'quantity' => abs($deltaQty),
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'platform' => $platformKey,
                        'request_id' => $requestId,
                        'source_device' => $sourceDevice,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                $lowStockAlert = (int) ($lockedProduct['low_stock_alert'] ?? 0);
                if ($db->tableExists('low_stock_alerts') && $lowStockAlert > 0) {
                    if ($newStock <= $lowStockAlert) {
                        $existingAlert = $db->table('low_stock_alerts')
                            ->select('id')
                            ->where('product_id', (int) $lockedProduct['product_id'])
                            ->where('resolved_at', null)
                            ->limit(1)
                            ->get()
                            ->getRowArray();

                        if (!$existingAlert) {
                            $db->table('low_stock_alerts')->insert([
                                'product_id' => (int) $lockedProduct['product_id'],
                                'stock_level' => $newStock,
                                'threshold' => $lowStockAlert,
                                'platform' => $platformKey,
                                'request_id' => $requestId,
                                'source_device' => $sourceDevice,
                                'created_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    } else {
                        $db->table('low_stock_alerts')
                            ->where('product_id', (int) $lockedProduct['product_id'])
                            ->where('resolved_at', null)
                            ->update([
                                'resolved_at' => date('Y-m-d H:i:s'),
                            ]);
                    }
                }

                $db->transCommit();

                log_message('info', sprintf(
                    'Auto load-cell stock sync applied - Product ID: %d, Platform: %s, Weight: %.3f, Old: %d, New: %d, Delta: %+d',
                    (int) $lockedProduct['product_id'],
                    $platformKey,
                    $currentWeight,
                    $oldStock,
                    $newStock,
                    $deltaQty
                ));
            } catch (\Throwable $e) {
                $db->transRollback();
                log_message('error', sprintf(
                    'Auto load-cell restock failed for Product ID %d on Platform %s: %s',
                    (int) ($resolvedProduct['product_id'] ?? 0),
                    $platformKey,
                    $e->getMessage()
                ));
            }
        }
    }

    private function resolveSystemUserId(): int
    {
        $db = \Config\Database::connect();

        $row = $db->table('users')
            ->select('id')
            ->orderBy('id', 'ASC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return isset($row['id']) ? (int) $row['id'] : 0;
    }

    private function resolvePlatformProduct(string $platform): ?array
    {
        $db = \Config\Database::connect();

        // Preferred mapping: products.load_cell_platform if present.
        if ($db->fieldExists('load_cell_platform', 'products')) {
            $mapped = $db->table('products')
                ->where('load_cell_platform', (int) $platform)
                ->orderBy('product_id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($mapped) {
                return $mapped;
            }
        }

        // Backward-compatible fallback requested by current deployment setup.
        if ($platform === '1') {
            return $db->table('products')
                ->where('item_name', 'Forge')
                ->where('brand', 'XBLACK')
                ->orderBy('product_id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray() ?: null;
        }

        if ($platform === '2') {
            return $db->table('products')
                ->where('item_name', 'Elite 1200')
                ->where('brand', 'XBLACK')
                ->orderBy('product_id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray() ?: null;
        }

        return null;
    }

    private function authorizeIngestRequest(): array
    {
        $expectedToken = trim((string) (env('LOAD_CELL_API_TOKEN') ?? ''));
        if ($expectedToken === '') {
            return [
                'ok' => true,
                'message' => null,
            ];
        }

        $providedToken = trim((string) (
            $this->request->getHeaderLine('X-Loadcell-Token')
            ?: $this->request->getHeaderLine('X-Load-Cell-Token')
        ));

        if ($providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
            return [
                'ok' => false,
                'message' => 'Unauthorized sensor token',
            ];
        }

        return [
            'ok' => true,
            'message' => null,
        ];
    }

    private function parseShelfPayload(): array
    {
        $json = $this->request->getJSON(true);
        if (!is_array($json)) {
            $json = [];
        }

        $shelf1Weight = $json['shelf1_weight'] ?? $this->request->getPost('shelf1_weight');
        $shelf1Stocks = $json['shelf1_stocks'] ?? $this->request->getPost('shelf1_stocks');
        $shelf2Weight = $json['shelf2_weight'] ?? $this->request->getPost('shelf2_weight');
        $shelf2Stocks = $json['shelf2_stocks'] ?? $this->request->getPost('shelf2_stocks');

        if (isset($json['shelves']) && is_array($json['shelves'])) {
            foreach ($json['shelves'] as $entry) {
                if (!is_array($entry)) {
                    continue;
                }

                $platform = (string) ($entry['platform'] ?? '');
                if ($platform === '1') {
                    $shelf1Weight = $entry['weight_grams'] ?? $entry['weight'] ?? $shelf1Weight;
                    $shelf1Stocks = $entry['computed_stock'] ?? $entry['stock'] ?? $shelf1Stocks;
                }

                if ($platform === '2') {
                    $shelf2Weight = $entry['weight_grams'] ?? $entry['weight'] ?? $shelf2Weight;
                    $shelf2Stocks = $entry['computed_stock'] ?? $entry['stock'] ?? $shelf2Stocks;
                }
            }
        }

        $data = [
            'shelf1_weight' => (float) ($shelf1Weight ?? 0),
            'shelf1_stocks' => (float) ($shelf1Stocks ?? 0),
            'shelf2_weight' => (float) ($shelf2Weight ?? 0),
            'shelf2_stocks' => (float) ($shelf2Stocks ?? 0),
        ];

        foreach ($data as $val) {
            if (!is_numeric($val) || $val < 0) {
                return [
                    'ok' => false,
                    'message' => 'Invalid data',
                ];
            }
        }

        $requestId = trim((string) (
            $json['request_id']
            ?? $this->request->getHeaderLine('X-Request-ID')
            ?? $this->request->getPost('request_id')
            ?? ''
        ));

        if ($requestId === '') {
            $requestId = null;
        }

        $sourceDevice = trim((string) (
            $json['source_device']
            ?? $this->request->getHeaderLine('X-Source-Device')
            ?? $this->request->getPost('source_device')
            ?? 'esp32'
        ));

        if ($sourceDevice === '') {
            $sourceDevice = null;
        }

        return [
            'ok' => true,
            'message' => null,
            'data' => $data,
            'request_id' => $requestId,
            'source_device' => $sourceDevice,
        ];
    }

    private function computeQuantityFromWeight(array $product, float $measuredWeight): int
    {
        $unitWeight = isset($product['unit_weight_grams']) ? (float) $product['unit_weight_grams'] : 0.0;
        if ($unitWeight <= 0 || $measuredWeight <= 0) {
            return 0;
        }

        $tolerancePercent = isset($product['weight_tolerance_percent'])
            ? (float) $product['weight_tolerance_percent']
            : 3.0;
        $tolerancePercent = max(0.0, min(100.0, $tolerancePercent));

        $rawQty = $measuredWeight / $unitWeight;
        $nearestQty = max(0, (int) round($rawQty));
        $delta = abs($rawQty - $nearestQty);
        $toleranceRatio = $tolerancePercent / 100;

        $computed = $delta <= $toleranceRatio
            ? $nearestQty
            : (int) floor($rawQty);

        return max(0, $computed);
    }

    private function applyBatchDelta($db, int $productId, int $deltaQty, string $platform, int $oldStock): void
    {
        if ($deltaQty === 0) {
            return;
        }

        if ($deltaQty > 0) {
            $this->insertBatchAddition($db, $productId, $deltaQty, 'load_cell', $platform);
            return;
        }

        $this->ensureBatchesInitialized($db, $productId, $oldStock);

        $toDeduct = abs($deltaQty);
        $batches = $db->table('product_stock_batches')
            ->select('id, quantity_remaining')
            ->where('product_id', $productId)
            ->where('quantity_remaining >', 0)
            ->orderBy('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END', '', false)
            ->orderBy('expiry_date', 'ASC')
            ->orderBy('received_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($batches as $batch) {
            if ($toDeduct <= 0) {
                break;
            }

            $available = (int) ($batch['quantity_remaining'] ?? 0);
            if ($available <= 0) {
                continue;
            }

            $consume = min($toDeduct, $available);

            $db->table('product_stock_batches')
                ->where('id', (int) $batch['id'])
                ->update([
                    'quantity_remaining' => $available - $consume,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            $toDeduct -= $consume;
        }

        if ($toDeduct > 0) {
            throw new \RuntimeException('Unable to apply FIFO batch deduction for product ID ' . $productId . '.');
        }
    }

    private function insertBatchAddition($db, int $productId, int $qty, string $sourceType, ?string $sourceRef = null): void
    {
        if ($qty <= 0) {
            return;
        }

        $expiryDate = $this->resolveProductExpiryDate($db, $productId);
        $now = date('Y-m-d H:i:s');

        $db->table('product_stock_batches')->insert([
            'product_id' => $productId,
            'source_type' => $sourceType,
            'source_ref' => $sourceRef,
            'expiry_date' => $expiryDate,
            'initial_quantity' => $qty,
            'quantity_remaining' => $qty,
            'received_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function ensureBatchesInitialized($db, int $productId, int $currentStock): void
    {
        if ($currentStock <= 0) {
            return;
        }

        $existing = $db->table('product_stock_batches')
            ->where('product_id', $productId)
            ->where('quantity_remaining >', 0)
            ->countAllResults();

        if ($existing > 0) {
            return;
        }

        $this->insertBatchAddition($db, $productId, $currentStock, 'bootstrap', null);
    }

    private function resolveProductExpiryDate($db, int $productId): ?string
    {
        if ($db->tableExists('eliquid_details')) {
            $eliquid = $db->table('eliquid_details')
                ->select('expiry_date')
                ->where('product_id', $productId)
                ->where('expiry_date IS NOT NULL', null, false)
                ->where("expiry_date != ''", null, false)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($eliquid['expiry_date'])) {
                return (string) $eliquid['expiry_date'];
            }
        }

        if ($db->tableExists('disposable_details')) {
            $disposable = $db->table('disposable_details')
                ->select('expiry_date')
                ->where('product_id', $productId)
                ->where('expiry_date IS NOT NULL', null, false)
                ->where("expiry_date != ''", null, false)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($disposable['expiry_date'])) {
                return (string) $disposable['expiry_date'];
            }
        }

        return null;
    }
}
