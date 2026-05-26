<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\ProductModel;

/**
 * BarcodeQueueController
 * ─────────────────────────────────────────────────────────────────
 * Receives barcodes from the Python scanner script and temporarily
 * stores them so the browser can poll and react without any
 * keyboard simulation.
 *
 * Authentication: X-Scanner-Token header (shared secret)
 *                 Set SCANNER_TOKEN in your .env file.
 *
 * Routes to add in app/Config/Routes.php:
 *
 *   $routes->post  ('barcode/queue',   'Cashier\BarcodeQueueController::push');
 *   $routes->get   ('barcode/latest',  'Cashier\BarcodeQueueController::latest');
 *   $routes->delete('barcode/latest',  'Cashier\BarcodeQueueController::clear');
 */
class BarcodeQueueController extends BaseController
{
    protected ProductModel $productModel;
    protected \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->db           = \Config\Database::connect();
    }

    // ─── Auth helpers ──────────────────────────────────────────────────────

    /**
     * Validate the X-Scanner-Token header against .env value.
     */
    private function authScanner(): bool
    {
        $expected = env('SCANNER_TOKEN');

        if (empty($expected)) {
            log_message('error', 'SCANNER_TOKEN is not set in .env');
            return false;
        }

        $provided = $this->request->getHeaderLine('X-Scanner-Token');
        return hash_equals($expected, $provided);
    }

    /**
     * Validate the browser session (cashier must be logged in).
     */
    private function authCashier(): bool
    {
        return session()->has('role') && session()->get('role') === 'cashier';
    }

    // ─── Endpoints ─────────────────────────────────────────────────────────

    /**
     * POST /barcode/queue
     *
     * Called by the Python/Arduino scanner script.
     *
     * Behaviour:
     * - If no entry exists for this terminal → insert with quantity = 1
     * - If the SAME barcode is already queued → increment quantity
     * - If a DIFFERENT barcode is queued     → replace it (quantity = 1)
     *
     * This means rapid successive scans of the same item accumulate
     * correctly, while switching to a new item starts fresh.
     */
    public function push()
    {
        if (!$this->authScanner()) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized — invalid scanner token',
            ])->setStatusCode(401);
        }

        $json    = $this->request->getJSON(true);
        $barcode = trim(strip_tags((string)($json['barcode'] ?? '')));

        if (strlen($barcode) < 3 || strlen($barcode) > 50) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid barcode length',
            ])->setStatusCode(400);
        }

        $terminalId = $this->request->getIPAddress();

        // Check what's currently in the queue for this terminal
        $existing = $this->db->table('scanner_queue')
            ->where('terminal_id', $terminalId)
            ->get()
            ->getRowArray();

        // ── Same barcode already queued → just increment quantity ──────────
        if ($existing && $existing['barcode'] === $barcode) {
            $newQty = (int)$existing['quantity'] + 1;

            $this->db->table('scanner_queue')
                ->where('terminal_id', $terminalId)
                ->update([
                    'quantity'   => $newQty,
                    'scanned_at' => date('Y-m-d H:i:s'),
                ]);

            return $this->response->setJSON([
                'status'   => 'success',
                'message'  => "Barcode '{$barcode}' quantity incremented to {$newQty}",
                'quantity' => $newQty,
            ])->setStatusCode(200);
        }

        // ── New or different barcode → look up product and (re)insert ──────
        $product = $this->productModel
            ->select('products.*, categories.category_name')
            ->join('categories', 'categories.category_id = products.category_id', 'left')
            ->where('products.barcode', $barcode)
            ->first();

        $productId   = $product['product_id'] ?? null;
        $productName = $product['item_name']   ?? null;
        $scanStatus  = 'not_found';

        if ($product) {
            $scanStatus = ($product['status'] === 'out_of_stock') ? 'out_of_stock' : 'success';
        }

        // Delete any stale entry then insert fresh
        $this->db->table('scanner_queue')->delete(['terminal_id' => $terminalId]);
        $this->db->table('scanner_queue')->insert([
            'terminal_id'  => $terminalId,
            'barcode'      => $barcode,
            'product_id'   => $productId,
            'product_name' => $productName,
            'scan_status'  => $scanStatus,
            'product_data' => $product ? json_encode($product) : null,
            'quantity'     => 1,
            'scanned_at'   => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status'   => 'success',
            'message'  => "Barcode '{$barcode}' queued ({$scanStatus})",
            'quantity' => 1,
        ])->setStatusCode(200);
    }

    /**
     * GET /barcode/latest
     *
     * Polled by the browser every 500 ms.
     * Returns the most recent scan (with accumulated quantity) and clears it.
     * The frontend should call addToCart() with the returned quantity.
     */
    public function latest()
    {
        if (!$this->authCashier()) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized',
            ])->setStatusCode(401);
        }

        try {
            $terminalId = $this->request->getIPAddress();

            $row = $this->db->table('scanner_queue')
                ->where('terminal_id', $terminalId)
                ->get()
                ->getRowArray();

            if (!$row) {
                return $this->response->setJSON(['status' => 'empty'])->setStatusCode(200);
            }

            // Delete immediately so the browser doesn't process it twice
            $this->db->table('scanner_queue')->delete(['terminal_id' => $terminalId]);

            $product  = $row['product_data'] ? json_decode($row['product_data'], true) : null;
            $quantity = max(1, (int)($row['quantity'] ?? 1));

            if ($product) {
                $stock    = (int)($product['stock']           ?? 0);
                $lowAlert = (int)($product['low_stock_alert'] ?? 10);

                $product['is_low_stock']       = $stock <= $lowAlert;
                $product['available_quantity'] = max(0, $stock);
                $product['stock_status']       = $stock <= 0
                    ? 'Out of Stock'
                    : ($stock <= $lowAlert ? 'Low Stock' : 'In Stock');
            }

            return $this->response->setJSON([
                'status'       => $row['scan_status'],  // success | out_of_stock | not_found
                'barcode'      => $row['barcode'],
                'quantity'     => $quantity,            // ← accumulated scan count
                'scanned_at'   => $row['scanned_at'],
                'product'      => $product,
                'product_name' => $row['product_name'],
            ])->setStatusCode(200);
        } catch (\Throwable $e) {
            log_message('error', '[BarcodeQueueController::latest] ' . $e->getMessage());
            return $this->response->setJSON(['status' => 'empty'])->setStatusCode(200);
        }
    }

    /**
     * DELETE /barcode/latest
     * Lets the browser explicitly clear a pending scan (optional).
     */
    public function clear()
    {
        if (!$this->authCashier()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])
                ->setStatusCode(401);
        }

        $terminalId = $this->request->getIPAddress();
        $this->db->table('scanner_queue')->delete(['terminal_id' => $terminalId]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Queue cleared'])
            ->setStatusCode(200);
    }
}
