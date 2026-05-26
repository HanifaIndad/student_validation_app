<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductItemModel;

class InventoryController extends BaseController
{
    protected ProductModel $productModel;
    protected ProductItemModel $productItemModel;
    private const SENSOR_STALE_SECONDS = 90;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->productItemModel = new ProductItemModel();
    }

    public function inventory()
    {
        if (!$this->canManageInventory()) {
            return redirect()->to('/login');
        }

        $search = trim($this->request->getGet('search') ?? '');
        $statusFilter = trim($this->request->getGet('status') ?? '');

        // Base query: products joined with category name
        $builder = $this->productModel
            ->select('products.*, categories.category_name')
            ->join('categories', 'categories.category_id = products.category_id', 'left')
            ->orderBy('products.item_name', 'ASC');

        if ($search !== '') {
            $builder->groupStart()
                ->like('products.item_name', $search)
                ->orLike('products.barcode', $search)
                ->orLike('products.brand', $search)
                ->groupEnd();
        }

        $products = $builder->findAll();

        $db = \Config\Database::connect();
        $productIds = array_map(static fn($p) => (int) ($p['product_id'] ?? 0), $products);
        $productIds = array_values(array_filter($productIds, static fn($id) => $id > 0));

        $soldByProduct = [];
        $replaceByProduct = [];
        $stockInByProduct = [];
        $previousStockByProduct = [];
        $fifoByProduct = [];
        $expiredByProduct = [];
        $expirableByProduct = [];
        $configuredExpiryByProduct = [];
        $firstToSellSerialsByProduct = [];
        $todayLoadCellStockOutByPlatform = [
            '1' => 0,
            '2' => 0,
        ];

        if (!empty($productIds)) {
            $soldRows = $db->table('transaction_items ti')
                ->select('ti.product_id, COALESCE(SUM(ti.quantity), 0) AS qty')
                ->join('transactions t', 't.transaction_id = ti.transaction_id', 'inner')
                ->whereIn('ti.product_id', $productIds)
                ->where('t.status', 'completed')
                ->groupBy('ti.product_id')
                ->get()
                ->getResultArray();

            foreach ($soldRows as $row) {
                $soldByProduct[(int) $row['product_id']] = (int) ($row['qty'] ?? 0);
            }

            $replaceRows = $db->table('return_items ri')
                ->select('ri.product_id, COALESCE(SUM(ri.quantity), 0) AS qty')
                ->join('returns r', 'r.return_id = ri.return_id', 'inner')
                ->whereIn('ri.product_id', $productIds)
                ->where('r.type', 'damaged')
                ->where('r.action', 'replace')
                ->groupBy('ri.product_id')
                ->get()
                ->getResultArray();

            foreach ($replaceRows as $row) {
                $replaceByProduct[(int) $row['product_id']] = (int) ($row['qty'] ?? 0);
            }

            $stockInPlaceholders = implode(',', array_fill(0, count($productIds), '?'));
            $stockInRows = $db->query(
                "
                SELECT rl.product_id, rl.quantity AS qty
                FROM restock_logs rl
                INNER JOIN (
                    SELECT product_id, MAX(id) AS latest_id
                    FROM restock_logs
                    WHERE product_id IN ({$stockInPlaceholders})
                      AND quantity > 0
                    GROUP BY product_id
                ) latest ON latest.latest_id = rl.id
                ",
                $productIds
            )->getResultArray();

            foreach ($stockInRows as $row) {
                $stockInByProduct[(int) $row['product_id']] = (int) ($row['qty'] ?? 0);
            }

            if ($db->tableExists('restock_logs')) {
                $placeholders = implode(',', array_fill(0, count($productIds), '?'));
                $latestRestockRows = $db->query(
                    "
                    SELECT rl.product_id, rl.old_stock
                    FROM restock_logs rl
                    INNER JOIN (
                        SELECT product_id, MAX(id) AS latest_id
                        FROM restock_logs
                        WHERE product_id IN ({$placeholders})
                        GROUP BY product_id
                    ) latest ON latest.latest_id = rl.id
                    ",
                    $productIds
                )->getResultArray();

                foreach ($latestRestockRows as $row) {
                    $previousStockByProduct[(int) $row['product_id']] = (int) ($row['old_stock'] ?? 0);
                }
            }

            if ($db->tableExists('product_stock_batches')) {
                $fifoRows = $db->table('product_stock_batches')
                    ->select('product_id, expiry_date, quantity_remaining')
                    ->whereIn('product_id', $productIds)
                    ->where('quantity_remaining >', 0)
                    ->orderBy('product_id', 'ASC')
                    ->orderBy('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END', '', false)
                    ->orderBy('expiry_date', 'ASC')
                    ->orderBy('received_at', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($fifoRows as $row) {
                    $pid = (int) ($row['product_id'] ?? 0);
                    if ($pid < 1) {
                        continue;
                    }

                    if (!isset($fifoByProduct[$pid])) {
                        $fifoByProduct[$pid] = [
                            'next_expiry' => $row['expiry_date'] ?? null,
                            'next_qty' => (int) ($row['quantity_remaining'] ?? 0),
                            'batch_count' => 0,
                            'total_qty' => 0,
                        ];
                    }

                    $fifoByProduct[$pid]['batch_count']++;
                    $fifoByProduct[$pid]['total_qty'] += (int) ($row['quantity_remaining'] ?? 0);
                }

                $expiredRows = $db->table('product_stock_batches')
                    ->select('product_id, COALESCE(SUM(quantity_remaining), 0) AS expired_qty, MIN(expiry_date) AS earliest_expired_date')
                    ->whereIn('product_id', $productIds)
                    ->where('quantity_remaining >', 0)
                    ->where('expiry_date IS NOT NULL', null, false)
                    ->where('expiry_date <', date('Y-m-d'))
                    ->groupBy('product_id')
                    ->get()
                    ->getResultArray();

                foreach ($expiredRows as $row) {
                    $pid = (int) ($row['product_id'] ?? 0);
                    if ($pid < 1) {
                        continue;
                    }

                    $expiredByProduct[$pid] = [
                        'qty' => (int) ($row['expired_qty'] ?? 0),
                        'earliest_date' => $row['earliest_expired_date'] ?? null,
                    ];
                }
            }

            if ($db->tableExists('eliquid_details')) {
                $eliquidExpirableRows = $db->table('eliquid_details')
                    ->select('product_id, expiry_date')
                    ->whereIn('product_id', $productIds)
                    ->where('expiry_date IS NOT NULL', null, false)
                    ->where("expiry_date != ''", null, false)
                    ->get()
                    ->getResultArray();

                foreach ($eliquidExpirableRows as $row) {
                    $pid = (int) ($row['product_id'] ?? 0);
                    if ($pid < 1) {
                        continue;
                    }

                    $expirableByProduct[$pid] = true;
                    if (!isset($configuredExpiryByProduct[$pid]) && !empty($row['expiry_date'])) {
                        $configuredExpiryByProduct[$pid] = (string) $row['expiry_date'];
                    }
                }
            }

            if ($db->tableExists('disposable_details')) {
                $disposableExpirableRows = $db->table('disposable_details')
                    ->select('product_id, expiry_date')
                    ->whereIn('product_id', $productIds)
                    ->where('expiry_date IS NOT NULL', null, false)
                    ->where("expiry_date != ''", null, false)
                    ->get()
                    ->getResultArray();

                foreach ($disposableExpirableRows as $row) {
                    $pid = (int) ($row['product_id'] ?? 0);
                    if ($pid < 1) {
                        continue;
                    }

                    $expirableByProduct[$pid] = true;
                    if (!isset($configuredExpiryByProduct[$pid]) && !empty($row['expiry_date'])) {
                        $configuredExpiryByProduct[$pid] = (string) $row['expiry_date'];
                    }
                }
            }

            if ($db->tableExists('product_items')) {
                foreach ($productIds as $pid) {
                    $serialRows = $db->table('product_items')
                        ->select('serial_number')
                        ->where('product_id', (int) $pid)
                        ->where('status', 'in_stock')
                        ->orderBy('product_item_id', 'ASC')
                        ->limit(3)
                        ->get()
                        ->getResultArray();

                    if (empty($serialRows)) {
                        continue;
                    }

                    $firstToSellSerialsByProduct[(int) $pid] = array_map(
                        static fn(array $row): string => (string) ($row['serial_number'] ?? ''),
                        $serialRows
                    );
                }
            }
        }

        if ($db->tableExists('shelf_readings')) {
            $today = date('Y-m-d');

            $firstReading = $db->table('shelf_readings')
                ->select('shelf1_stocks, shelf2_stocks')
                ->where('DATE(created_at)', $today)
                ->orderBy('id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();

            $latestReading = $db->table('shelf_readings')
                ->select('shelf1_stocks, shelf2_stocks')
                ->where('DATE(created_at)', $today)
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($firstReading) && !empty($latestReading)) {
                $firstShelf1 = (float) ($firstReading['shelf1_stocks'] ?? 0);
                $firstShelf2 = (float) ($firstReading['shelf2_stocks'] ?? 0);
                $lastShelf1 = (float) ($latestReading['shelf1_stocks'] ?? 0);
                $lastShelf2 = (float) ($latestReading['shelf2_stocks'] ?? 0);

                $todayLoadCellStockOutByPlatform['1'] = (int) max(0, round($firstShelf1 - $lastShelf1));
                $todayLoadCellStockOutByPlatform['2'] = (int) max(0, round($firstShelf2 - $lastShelf2));
            }
        }

        // Derive fresh live_status
        $products = array_map(function ($p) use ($soldByProduct, $replaceByProduct, $stockInByProduct, $previousStockByProduct, $fifoByProduct, $expiredByProduct, $expirableByProduct, $configuredExpiryByProduct, $firstToSellSerialsByProduct, $todayLoadCellStockOutByPlatform) {
            $productId = (int) ($p['product_id'] ?? 0);
            $platform = $this->normalizePlatform((string) ($p['load_cell_platform'] ?? ''));
            $qtySold = (int) ($soldByProduct[$productId] ?? 0);
            $qtyReplaced = (int) ($replaceByProduct[$productId] ?? 0);
            $qtyAdded = (int) ($stockInByProduct[$productId] ?? 0);
            $fifoMeta = $fifoByProduct[$productId] ?? null;
            $expiredMeta = $expiredByProduct[$productId] ?? null;
            $firstSerials = $firstToSellSerialsByProduct[$productId] ?? [];

            $p['live_status'] = $this->productModel->getStockStatus(
                (int) $p['stock'],
                (int) ($p['low_stock_alert'] ?? 0)
            );

            $p['qty_sold'] = $qtySold;
            $p['qty_replaced'] = $qtyReplaced;
            $p['qty_taken'] = $qtySold + $qtyReplaced;
            $p['qty_added'] = $qtyAdded;
            $p['previous_stock'] = array_key_exists($productId, $previousStockByProduct)
                ? (int) $previousStockByProduct[$productId]
                : null;
            $p['fifo_next_expiry'] = $fifoMeta['next_expiry'] ?? null;
            $p['fifo_next_qty'] = (int) ($fifoMeta['next_qty'] ?? 0);
            $p['fifo_batch_count'] = (int) ($fifoMeta['batch_count'] ?? 0);
            $p['fifo_total_qty'] = (int) ($fifoMeta['total_qty'] ?? 0);
            $p['expired_qty'] = (int) ($expiredMeta['qty'] ?? 0);
            $p['earliest_expired_date'] = $expiredMeta['earliest_date'] ?? null;
            $p['has_expired_stock'] = (int) ($p['expired_qty'] ?? 0) > 0;
            $p['has_expiry_date'] = isset($expirableByProduct[$productId]);
            $p['configured_expiry_date'] = $configuredExpiryByProduct[$productId] ?? null;
            $p['first_to_sell_serials'] = $firstSerials;
            $p['first_to_sell_serial'] = $firstSerials[0] ?? null;
            $p['today_load_cell_stock_out'] = (int) ($platform !== null ? ($todayLoadCellStockOutByPlatform[$platform] ?? 0) : 0);

            return $p;
        }, $products);

        // Apply status filter if provided
        if ($statusFilter !== '' && in_array($statusFilter, ['in_stock', 'low_stock', 'out_of_stock'])) {
            $products = array_filter($products, fn($p) => $p['live_status'] === $statusFilter);
        }

        // Summary counts for stat cards
        $summary = [
            'total' => count($products),
            'in_stock' => count(array_filter($products, fn($p) => $p['live_status'] === 'in_stock')),
            'low_stock' => count(array_filter($products, fn($p) => $p['live_status'] === 'low_stock')),
            'out_of_stock' => count(array_filter($products, fn($p) => $p['live_status'] === 'out_of_stock')),
        ];

        return view('cashier/inventory', [
            'activeMenu' => 'inventory',
            'products' => $products,
            'summary' => $summary,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function restock()
    {
        // Verify it's a POST request
        if (!$this->request->is('post')) {
            return redirect()->to('/cashier/inventory')->with('error', 'Invalid request method.');
        }

        // Check user role
        if (!$this->canManageInventory()) {
            return redirect()->to('/login');
        }

        // Get form data
        $productId = $this->request->getPost('product_id');
        $quantity = $this->request->getPost('quantity');
        $notes = trim((string) ($this->request->getPost('notes') ?? ''));
        $restockSource = trim((string) ($this->request->getPost('restock_source') ?? 'manual'));
        $platform = trim((string) ($this->request->getPost('load_cell_platform') ?? ''));
        $measuredWeight = $this->request->getPost('measured_weight_grams');
        $manufacturedDate = trim((string) ($this->request->getPost('manufactured_date') ?? ''));
        $expiryDate = trim((string) ($this->request->getPost('expiry_date') ?? ''));

        // Validate input exists
        if (empty($productId)) {
            return redirect()->back()->with('error', 'Product ID is required.');
        }

        if ($restockSource !== 'manual' && $restockSource !== 'load_cell') {
            $restockSource = 'manual';
        }

        if ($restockSource === 'manual' && empty($quantity)) {
            return redirect()->back()->with('error', 'Product ID and quantity are required.');
        }

        // Convert to integers
        $productId = (int) $productId;
        $quantity = (int) $quantity;

        // Validate values
        if ($productId < 1) {
            return redirect()->back()->with('error', 'Invalid product ID.');
        }

        // Find the product
        $product = $this->productModel->find($productId);

        if (!$product) {
            log_message('error', 'Restock failed: Product not found - ID: ' . $productId);
            return redirect()->back()->with('error', 'Product not found.');
        }

        $computedMeta = null;

        if ($restockSource === 'load_cell') {
            if ($measuredWeight === null || $measuredWeight === '' || !is_numeric($measuredWeight)) {
                return redirect()->back()->with('error', 'Measured weight is required for load-cell restock.');
            }

            $computedMeta = $this->computeQuantityFromWeight(
                $product,
                (float) $measuredWeight,
                $platform !== '' ? $platform : null
            );

            if (!$computedMeta['ok']) {
                return redirect()->back()->with('error', $computedMeta['message']);
            }

            $quantity = (int) $computedMeta['quantity'];
        }

        if ($quantity < 1) {
            return redirect()->back()->with('error', 'Quantity must be at least 1.');
        }

        if ($quantity > 10000) {
            return redirect()->back()->with('error', 'Quantity seems too large. Please verify.');
        }

        // Stock is derived from per-item serial records.
        $currentStock = $this->productItemModel->getInStockCount($productId);
        $newStock = $currentStock + $quantity;

        // Update database using Query Builder (bypasses validation)
        $db = \Config\Database::connect();
        $productHasExpiry = $this->productHasExpiryDate($db, $productId);

        if ($productHasExpiry) {
            if ($manufacturedDate === '' || $expiryDate === '') {
                return redirect()->back()->with('error', 'Manufactured Date and Expiry Date are required for this product.');
            }

            if (strtotime($manufacturedDate) > strtotime($expiryDate)) {
                return redirect()->back()->with('error', 'Manufactured Date cannot be later than Expiry Date.');
            }
        } elseif (($manufacturedDate === '' && $expiryDate !== '') || ($manufacturedDate !== '' && $expiryDate === '')) {
            return redirect()->back()->with('error', 'Please provide both Manufactured Date and Expiry Date, or leave both blank.');
        }

        try {
            if ($db->tableExists('product_items')) {
                $productCode = strtoupper(trim((string) ($product['product_code'] ?? '')));
                if (!$this->isValidProductCode($productCode)) {
                    $productCode = $this->generateUniqueProductCode($db, $productId);
                    if ($productCode === null) {
                        return redirect()->back()->with('error', 'Product code range VPA-000 to VPA-999 is already full.');
                    }

                    $db->table('products')
                        ->where('product_id', $productId)
                        ->update([
                            'product_code' => $productCode,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                }

                $this->productItemModel->createInStockItems($productId, $productCode, $quantity);
                $newStock = $this->productItemModel->syncProductStock($productId);
            } else {
                $updated = $db->table('products')
                    ->where('product_id', $productId)
                    ->update([
                        'stock' => $newStock,
                        'status' => $this->productModel->getStockStatus($newStock, (int) ($product['low_stock_alert'] ?? 0)),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                if ($updated === false) {
                    throw new \Exception('Database update returned false');
                }
            }

            if ($db->tableExists('product_stock_batches')) {
                $this->createFifoBatchFromRestock(
                    $db,
                    $productId,
                    $quantity,
                    $restockSource,
                    $platform !== '' ? $platform : null,
                    $manufacturedDate !== '' ? $manufacturedDate : null,
                    $expiryDate !== '' ? $expiryDate : null
                );
            }

            // Log success
            log_message('info', sprintf(
                'Product restocked - ID: %d, Name: %s, Old Stock: %d, New Stock: %d, Added: %d, User: %s',
                $productId,
                $product['item_name'],
                $currentStock,
                $newStock,
                $quantity,
                session()->get('username') ?? 'unknown'
            ));

            // Save restock log for admin notifications
            $db->table('restock_logs')->insert([
                'product_id' => $productId,
                'user_id' => (int) session()->get('user_id'),
                'quantity' => $quantity,
                'old_stock' => $currentStock,
                'new_stock' => $newStock,
                'notes' => $notes !== '' ? $notes : '',
                'restock_source' => $restockSource,
                'measured_weight_grams' => $computedMeta['measured_weight_grams'] ?? null,
                'unit_weight_grams' => $computedMeta['unit_weight_grams'] ?? null,
                'tolerance_percent' => $computedMeta['tolerance_percent'] ?? null,
                'computed_quantity' => $computedMeta['quantity'] ?? null,
                'load_cell_platform' => $computedMeta['platform'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            // Build success message
            $successMsg = sprintf(
                'Successfully restocked %s (+%d). Stock updated from %d to %d.',
                (string) $product['item_name'],
                $quantity,
                $currentStock,
                $newStock
            );

            return redirect()->to('/cashier/inventory')->with('success', $successMsg);
        } catch (\Exception $e) {
            log_message('error', 'Restock exception for product ' . $productId . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update stock. Please try again.');
        }
    }

    public function activity(int $productId)
    {
        if (!$this->canManageInventory()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized access',
            ])->setStatusCode(401);
        }

        if ($productId < 1) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid product ID',
            ])->setStatusCode(400);
        }

        $product = $this->productModel->find($productId);
        if (!$product) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Product not found',
            ])->setStatusCode(404);
        }

        $db = \Config\Database::connect();

        $sql = "
            SELECT * FROM (
                SELECT
                    rl.created_at AS activity_at,
                    'stock_in' AS activity_type,
                    rl.quantity AS quantity_change,
                    CONCAT_WS(
                        ' ',
                        'Restocked',
                        COALESCE(NULLIF(?, ''), 'Item'),
                        'by',
                        COALESCE(
                            NULLIF(CONCAT(sd.first_name, ' ', sd.last_name), ' '),
                            NULLIF(CONCAT(ad.first_name, ' ', ad.last_name), ' '),
                            u.username,
                            'Unknown'
                        ),
                        CASE
                            WHEN rl.restock_source = 'load_cell' AND rl.measured_weight_grams IS NOT NULL THEN
                                CONCAT(
                                    '(Load cell ',
                                    COALESCE(rl.load_cell_platform, '-'),
                                    ': ',
                                    rl.measured_weight_grams,
                                    'g, computed ',
                                    COALESCE(rl.computed_quantity, rl.quantity),
                                    ')'
                                )
                            ELSE ''
                        END
                    ) AS description,
                    NULL AS notes,
                    rl.new_stock AS balance_after,
                    NULL AS reference
                FROM restock_logs rl
                LEFT JOIN users u ON u.id = rl.user_id
                LEFT JOIN staff_details sd ON sd.user_id = u.id
                LEFT JOIN admin_details ad ON ad.user_id = u.id
                WHERE rl.product_id = ?

                UNION ALL

                SELECT
                    t.transaction_date AS activity_at,
                    'stock_out_sale' AS activity_type,
                    -ti.quantity AS quantity_change,
                    CONCAT('Sold via transaction ', COALESCE(t.transaction_ref, CONCAT('#', t.transaction_id))) AS description,
                    NULL AS notes,
                    NULL AS balance_after,
                    t.transaction_ref AS reference
                FROM transaction_items ti
                INNER JOIN transactions t ON t.transaction_id = ti.transaction_id
                WHERE ti.product_id = ?
                  AND t.status = 'completed'

                UNION ALL

                SELECT
                    r.created_at AS activity_at,
                    'stock_out_replace' AS activity_type,
                    -ri.quantity AS quantity_change,
                    CONCAT('Damaged return replacement (', COALESCE(r.return_ref, CONCAT('#', r.return_id)), ')') AS description,
                    r.notes AS notes,
                    NULL AS balance_after,
                    r.return_ref AS reference
                FROM return_items ri
                INNER JOIN returns r ON r.return_id = ri.return_id
                WHERE ri.product_id = ?
                  AND r.type = 'damaged'
                  AND r.action = 'replace'
            ) logs
            ORDER BY activity_at DESC
            LIMIT 30
        ";

        $activityRows = $db->query($sql, [(string) ($product['item_name'] ?? ''), $productId, $productId, $productId])->getResultArray();

        return $this->response->setJSON([
            'status' => 'success',
            'product' => [
                'product_id' => (int) $product['product_id'],
                'item_name' => (string) ($product['item_name'] ?? ''),
            ],
            'logs' => array_map(static function (array $row): array {
                return [
                    'activity_at' => $row['activity_at'] ?? null,
                    'activity_type' => $row['activity_type'] ?? 'unknown',
                    'quantity_change' => (int) ($row['quantity_change'] ?? 0),
                    'description' => (string) ($row['description'] ?? ''),
                    'notes' => $row['notes'] ?? null,
                    'balance_after' => isset($row['balance_after']) ? (int) $row['balance_after'] : null,
                    'reference' => $row['reference'] ?? null,
                ];
            }, $activityRows),
        ])->setStatusCode(200);
    }

    public function loadCellReading()
    {
        if (!$this->canManageInventory()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized access',
            ])->setStatusCode(401);
        }

        $productId = (int) ($this->request->getGet('product_id') ?? 0);
        $platform = trim((string) ($this->request->getGet('platform') ?? '1'));

        if ($productId < 1) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid product ID',
            ])->setStatusCode(400);
        }

        $product = $this->productModel->find($productId);
        if (!$product) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Product not found',
            ])->setStatusCode(404);
        }

        $latest = $this->readLatestPlatformWeight($platform);
        if (!$latest['ok']) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $latest['message'],
            ])->setStatusCode(400);
        }

        $computed = $this->computeQuantityFromWeight($product, (float) $latest['weight'], $platform);
        if (!$computed['ok']) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $computed['message'],
            ])->setStatusCode(400);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'product_id' => $productId,
            'product_name' => (string) ($product['item_name'] ?? ''),
            'platform' => $platform,
            'sensor_at' => $latest['sensor_at'],
            'measured_weight_grams' => $computed['measured_weight_grams'],
            'unit_weight_grams' => $computed['unit_weight_grams'],
            'tolerance_percent' => $computed['tolerance_percent'],
            'computed_quantity' => $computed['quantity'],
            'raw_quantity' => $computed['raw_quantity'],
            'rounding_delta' => $computed['rounding_delta'],
        ])->setStatusCode(200);
    }

    private function canManageInventory(): bool
    {
        return in_array((string) session()->get('role'), ['cashier', 'admin', 'staff'], true);
    }

    private function readLatestPlatformWeight(string $platform): array
    {
        $column = $platform === '2' ? 'shelf2_weight' : 'shelf1_weight';
        $db = \Config\Database::connect();

        if (!$db->tableExists('shelf_readings')) {
            return [
                'ok' => false,
                'message' => 'No load-cell readings found yet.',
            ];
        }

        $latest = $db->table('shelf_readings')
            ->select("{$column} AS weight, created_at")
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if (!$latest || !isset($latest['weight'])) {
            return [
                'ok' => false,
                'message' => 'No load-cell readings available.',
            ];
        }

        $weight = (float) $latest['weight'];
        if ($weight <= 0) {
            return [
                'ok' => false,
                'message' => 'Measured weight is empty. Place items on the load-cell platform and try again.',
            ];
        }

        $sensorAt = $latest['created_at'] ?? null;
        if (!empty($sensorAt) && (time() - strtotime((string) $sensorAt)) > self::SENSOR_STALE_SECONDS) {
            return [
                'ok' => false,
                'message' => 'Latest sensor reading is stale. Please refresh sensor data and try again.',
            ];
        }

        return [
            'ok' => true,
            'weight' => round($weight, 3),
            'sensor_at' => $sensorAt,
        ];
    }

    private function computeQuantityFromWeight(array $product, float $measuredWeight, ?string $platform = null): array
    {
        $unitWeight = isset($product['unit_weight_grams']) ? (float) $product['unit_weight_grams'] : 0.0;
        if ($unitWeight <= 0) {
            return [
                'ok' => false,
                'message' => 'This product has no unit weight configured. Ask admin to set weight per item.',
            ];
        }

        $tolerancePercent = isset($product['weight_tolerance_percent'])
            ? (float) $product['weight_tolerance_percent']
            : 3.0;
        $tolerancePercent = max(0.0, min(100.0, $tolerancePercent));

        if ($measuredWeight <= 0) {
            return [
                'ok' => false,
                'message' => 'Measured weight must be greater than zero.',
            ];
        }

        $rawQty = $measuredWeight / $unitWeight;
        $nearestQty = (int) round($rawQty);
        $nearestQty = max(0, $nearestQty);
        $delta = abs($rawQty - $nearestQty);
        $toleranceRatio = $tolerancePercent / 100;

        $computedQty = $delta <= $toleranceRatio
            ? $nearestQty
            : (int) floor($rawQty);

        if ($computedQty < 1) {
            return [
                'ok' => false,
                'message' => 'Measured weight is below one item unit. Please verify the product selection and reading.',
            ];
        }

        return [
            'ok' => true,
            'quantity' => $computedQty,
            'raw_quantity' => round($rawQty, 4),
            'rounding_delta' => round($delta, 4),
            'measured_weight_grams' => round($measuredWeight, 3),
            'unit_weight_grams' => round($unitWeight, 3),
            'tolerance_percent' => round($tolerancePercent, 2),
            'platform' => $platform,
        ];
    }

    private function createFifoBatchFromRestock($db, int $productId, int $quantity, string $sourceType, ?string $sourceRef = null, ?string $manufacturedDate = null, ?string $expiryDate = null): void
    {
        if ($quantity <= 0) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        $db->table('product_stock_batches')->insert([
            'product_id' => $productId,
            'source_type' => $sourceType,
            'source_ref' => $sourceRef,
            'manufactured_date' => $manufacturedDate,
            'expiry_date' => $expiryDate,
            'initial_quantity' => $quantity,
            'quantity_remaining' => $quantity,
            'received_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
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

    private function productHasExpiryDate($db, int $productId): bool
    {
        if ($db->tableExists('eliquid_details')) {
            $eliquid = $db->table('eliquid_details')
                ->select('product_id')
                ->where('product_id', $productId)
                ->where('expiry_date IS NOT NULL', null, false)
                ->where("expiry_date != ''", null, false)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($eliquid)) {
                return true;
            }
        }

        if ($db->tableExists('disposable_details')) {
            $disposable = $db->table('disposable_details')
                ->select('product_id')
                ->where('product_id', $productId)
                ->where('expiry_date IS NOT NULL', null, false)
                ->where("expiry_date != ''", null, false)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($disposable)) {
                return true;
            }
        }

        return false;
    }

    private function isValidProductCode(?string $productCode): bool
    {
        return preg_match('/^VPA-[0-9]{3}$/', strtoupper(trim((string) $productCode))) === 1;
    }

    private function generateUniqueProductCode(\CodeIgniter\Database\BaseConnection $db, int $productId): ?string
    {
        $start = max(0, min(999, $productId - 1));

        for ($offset = 0; $offset <= 999; $offset++) {
            $candidateNumber = ($start + $offset) % 1000;
            $candidate = sprintf('VPA-%03d', $candidateNumber);

            $exists = $db->table('products')
                ->where('product_code', $candidate)
                ->where('product_id !=', $productId)
                ->countAllResults();

            if ($exists === 0) {
                return $candidate;
            }
        }

        return null;
    }

    private function normalizePlatform(string $platform): ?string
    {
        if ($platform === '') {
            return null;
        }

        if (preg_match('/([12])/', $platform, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
