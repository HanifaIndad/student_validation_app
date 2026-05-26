<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

class BarcodeController extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        helper(['text', 'security']);
    }

    /**
     * Scan barcode and return product details
     * Supports both POST and GET methods
     */
    public function scan()
    {
        // Check authentication
        if (session()->get('role') !== 'cashier') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        // Get barcode — frontend sends JSON body, so read getJSON first,
        // fall back to getPost (form data) and getGet (query string)
        $json    = $this->request->getJSON(true);
        $barcode = $json['barcode']
            ?? $this->request->getPost('barcode')
            ?? $this->request->getGet('barcode');

        // Trim early so validation length checks are accurate
        $barcode = trim((string) $barcode);

        // Validation — avoid alpha_numeric_punct which can reject pure digit strings
        // in some CI4 versions; use a permissive regex instead
        $validation = \Config\Services::validation();
        $validation->setRules([
            'barcode' => [
                'label' => 'Barcode',
                'rules' => 'required|min_length[3]|max_length[50]|regex_match[/^[a-zA-Z0-9\-_\.]+$/]',
                'errors' => [
                    'required'    => 'Barcode is required',
                    'min_length'  => 'Barcode must be at least 3 characters',
                    'max_length'  => 'Barcode cannot exceed 50 characters',
                    'regex_match' => 'Barcode contains invalid characters'
                ]
            ]
        ]);

        if (!$validation->run(['barcode' => $barcode])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $validation->getError('barcode') ?? 'Invalid barcode format'
            ])->setStatusCode(400);
        }

        // Sanitize barcode
        $barcode = trim($barcode);
        $barcode = strip_tags($barcode);

        try {
            // Find product with comprehensive data
            $product = $this->productModel
                ->select('products.*, categories.category_name')
                ->join('categories', 'categories.category_id = products.category_id', 'left')
                ->where('products.barcode', $barcode)
                ->where('products.status !=', 'out_of_stock')
                ->first();

            if ($product) {
                // Log successful scan
                $this->logScan($barcode, $product['product_id'], 'success');

                // Add computed fields
                $product['is_low_stock'] = ($product['stock'] <= ($product['low_stock_alert'] ?? 10));
                $product['stock_status'] = $this->getStockStatus($product);
                $product['available_quantity'] = max(0, $product['stock']);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Product found',
                    'product' => $product
                ])->setStatusCode(200);
            }

            // Check if barcode exists but is out of stock
            $outOfStockProduct = $this->productModel
                ->where('barcode', $barcode)
                ->where('status', 'out_of_stock')
                ->first();

            if ($outOfStockProduct) {
                $this->logScan($barcode, $outOfStockProduct['product_id'], 'out_of_stock');

                return $this->response->setJSON([
                    'status' => 'out_of_stock',
                    'message' => 'Product is currently out of stock',
                    'product_name' => $outOfStockProduct['item_name'] ?? 'Unknown Product'
                ])->setStatusCode(200);
            }

            // Product not found
            $this->logScan($barcode, null, 'not_found');

            return $this->response->setJSON([
                'status' => 'not_found',
                'message' => 'No product found with barcode: ' . esc($barcode)
            ])->setStatusCode(404);
        } catch (\Exception $e) {
            log_message('error', 'Barcode scan error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'An error occurred while scanning. Please try again.'
            ])->setStatusCode(500);
        }
    }

    /**
     * Bulk barcode lookup (for faster batch scanning)
     */
    public function scanBulk()
    {
        // Check authentication
        if (session()->get('role') !== 'cashier') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        $barcodes = $this->request->getJSON(true)['barcodes'] ?? [];

        if (empty($barcodes) || !is_array($barcodes)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No barcodes provided'
            ])->setStatusCode(400);
        }

        // Limit bulk requests
        if (count($barcodes) > 50) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Maximum 50 barcodes per request'
            ])->setStatusCode(400);
        }

        // Sanitize all barcodes
        $barcodes = array_map(function ($barcode) {
            return trim(strip_tags($barcode));
        }, $barcodes);

        try {
            $products = $this->productModel
                ->select('products.*, categories.category_name')
                ->join('categories', 'categories.category_id = products.category_id', 'left')
                ->whereIn('products.barcode', $barcodes)
                ->where('products.status !=', 'out_of_stock')
                ->findAll();

            // Add computed fields
            $products = array_map(function ($product) {
                $product['is_low_stock'] = ($product['stock'] <= ($product['low_stock_alert'] ?? 10));
                $product['stock_status'] = $this->getStockStatus($product);
                $product['available_quantity'] = max(0, $product['stock']);
                return $product;
            }, $products);

            return $this->response->setJSON([
                'status' => 'success',
                'count' => count($products),
                'products' => $products
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Bulk barcode scan error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Bulk scan failed'
            ])->setStatusCode(500);
        }
    }

    /**
     * Verify barcode exists and is unique (for admin/product management)
     */
    public function verify()
    {
        $json             = $this->request->getJSON(true);
        $barcode          = $json['barcode']
            ?? $this->request->getPost('barcode')
            ?? $this->request->getGet('barcode');
        $excludeProductId = $json['exclude_product_id']
            ?? $this->request->getPost('exclude_product_id');

        if (!$barcode) {
            return $this->response->setJSON([
                'valid' => false,
                'message' => 'Barcode is required'
            ])->setStatusCode(400);
        }

        // Sanitize
        $barcode = trim(strip_tags($barcode));

        try {
            $query = $this->productModel->where('barcode', $barcode);

            if ($excludeProductId) {
                $query->where('product_id !=', $excludeProductId);
            }

            $exists = $query->first();

            return $this->response->setJSON([
                'valid' => !$exists,
                'message' => $exists ? 'Barcode already exists' : 'Barcode is available',
                'exists' => (bool)$exists,
                'product_name' => $exists ? $exists['item_name'] : null
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Barcode verification error: ' . $e->getMessage());

            return $this->response->setJSON([
                'valid' => false,
                'message' => 'Verification failed'
            ])->setStatusCode(500);
        }
    }

    /**
     * Search products by partial barcode (for manual entry assistance)
     */
    public function search()
    {
        // Check authentication
        if (session()->get('role') !== 'cashier') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        $searchTerm = $this->request->getGet('q');

        if (!$searchTerm || strlen($searchTerm) < 2) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Search term must be at least 2 characters'
            ])->setStatusCode(400);
        }

        // Sanitize
        $searchTerm = trim(strip_tags($searchTerm));

        try {
            $products = $this->productModel
                ->select('products.*, categories.category_name')
                ->join('categories', 'categories.category_id = products.category_id', 'left')
                ->groupStart()
                ->like('products.barcode', $searchTerm)
                ->orLike('products.item_name', $searchTerm)
                ->groupEnd()
                ->where('products.status !=', 'out_of_stock')
                ->limit(10)
                ->findAll();

            return $this->response->setJSON([
                'status' => 'success',
                'count' => count($products),
                'products' => $products
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Barcode search error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Search failed'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get stock status description
     */
    private function getStockStatus(array $product): string
    {
        $stock = $product['stock'] ?? 0;
        $lowStockAlert = $product['low_stock_alert'] ?? 10;

        if ($stock <= 0) {
            return 'Out of Stock';
        } elseif ($stock <= $lowStockAlert) {
            return 'Low Stock';
        } else {
            return 'In Stock';
        }
    }

    /**
     * Log scan activity for audit trail
     */
    private function logScan(string $barcode, ?int $productId, string $result): void
    {
        try {
            // Optional: Create a barcode_scans table to track:
            // - When scans happen
            // - Which cashier scanned
            // - Success/failure rates
            // - Most scanned products

            $db = \Config\Database::connect();

            // Check if table exists
            if ($db->tableExists('barcode_scans')) {
                $logData = [
                    'barcode' => $barcode,
                    'product_id' => $productId,
                    'user_id' => session()->get('user_id'),
                    'cashier_name' => session()->get('full_name'),
                    'result' => $result,
                    'scanned_at' => date('Y-m-d H:i:s'),
                    'ip_address' => $this->request->getIPAddress()
                ];

                $db->table('barcode_scans')->insert($logData);
            }
        } catch (\Exception $e) {
            // Silent fail - logging should not break the scan functionality
            log_message('debug', 'Barcode scan logging failed: ' . $e->getMessage());
        }
    }

    /**
     * Get scan statistics (for admin dashboard)
     */
    public function getStats()
    {
        // Check admin authentication
        if (!in_array(session()->get('role'), ['admin', 'cashier'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $db = \Config\Database::connect();

            if (!$db->tableExists('barcode_scans')) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Scan logging not enabled'
                ])->setStatusCode(404);
            }

            $builder = $db->table('barcode_scans');

            // Get stats for today
            $today = date('Y-m-d');

            $stats = [
                'total_scans_today' => $builder->where('DATE(scanned_at)', $today)->countAllResults(false),
                'successful_scans' => $builder->where('DATE(scanned_at)', $today)->where('result', 'success')->countAllResults(false),
                'failed_scans' => $builder->where('DATE(scanned_at)', $today)->where('result', 'not_found')->countAllResults(false),
                'out_of_stock_scans' => $builder->where('DATE(scanned_at)', $today)->where('result', 'out_of_stock')->countAllResults(false)
            ];

            // Get most scanned products today
            $mostScanned = $db->query("
                SELECT p.item_name, p.barcode, COUNT(*) as scan_count
                FROM barcode_scans bs
                JOIN products p ON p.product_id = bs.product_id
                WHERE DATE(bs.scanned_at) = ?
                AND bs.result = 'success'
                GROUP BY p.product_id
                ORDER BY scan_count DESC
                LIMIT 5
            ", [$today])->getResultArray();

            $stats['most_scanned_products'] = $mostScanned;

            return $this->response->setJSON([
                'status' => 'success',
                'stats' => $stats
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Barcode stats error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to retrieve stats'
            ])->setStatusCode(500);
        }
    }
}
