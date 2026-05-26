<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\ProductItemModel;
use App\Models\EliquidDetailModel;
use App\Models\DisposableDetailModel;
use App\Models\VapeKitDetailModel;
use App\Models\DeviceDetailModel;

class ProductController extends BaseController
{
    private function json(array $payload): \CodeIgniter\HTTP\Response
    {
        return $this->response->setJSON(
            array_merge($payload, ['csrf_token' => csrf_hash()])
        );
    }

    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin/manage-item', [
            'activeMenu' => 'items',
            'categories' => (new CategoryModel())->findAll(),
        ]);
    }

    public function getProducts()
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $productModel = new ProductModel();
        $products = $productModel->getProductsWithCategory();

        foreach ($products as &$product) {
            $product['status'] = $productModel->getStockStatus(
                $product['stock'],
                $product['low_stock_alert'] ?? 0
            );
        }

        return $this->json(['success' => true, 'products' => $products]);
    }

    public function add()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin/add-item', [
            'activeMenu' => 'items',
            'categories' => (new CategoryModel())->findAll(),
        ]);
    }

    public function updatePrice()
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $productId = (int) ($this->request->getPost('product_id') ?? 0);
        $newPriceRaw = trim((string) ($this->request->getPost('new_price') ?? ''));
        $notes = trim((string) ($this->request->getPost('notes') ?? ''));

        if ($productId < 1) {
            return $this->json(['success' => false, 'message' => 'Invalid product ID.']);
        }

        if ($newPriceRaw === '' || !is_numeric($newPriceRaw)) {
            return $this->json(['success' => false, 'message' => 'Please enter a valid price amount.']);
        }

        $newPrice = round((float) $newPriceRaw, 2);
        if ($newPrice <= 0) {
            return $this->json(['success' => false, 'message' => 'Price must be greater than 0.']);
        }

        $productModel = new ProductModel();
        $product = $productModel->find($productId);
        if (!$product) {
            return $this->json(['success' => false, 'message' => 'Product not found.']);
        }

        $oldPrice = round((float) ($product['price'] ?? 0), 2);
        if (abs($oldPrice - $newPrice) < 0.00001) {
            return $this->json(['success' => false, 'message' => 'New price is the same as the current price.']);
        }

        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            $updated = $db->table('products')
                ->where('product_id', $productId)
                ->update([
                    'price' => $newPrice,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if ($updated === false) {
                throw new \RuntimeException('Failed to update product price.');
            }

            if ($db->tableExists('product_price_logs')) {
                $inserted = $db->table('product_price_logs')->insert([
                    'product_id' => $productId,
                    'user_id' => (int) (session()->get('user_id') ?? 0),
                    'old_price' => $oldPrice,
                    'new_price' => $newPrice,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                if ($inserted === false) {
                    throw new \RuntimeException('Failed to write price activity log.');
                }
            }

            $db->transCommit();

            return $this->json([
                'success' => true,
                'message' => 'Price updated successfully.',
                'product_id' => $productId,
                'old_price' => $oldPrice,
                'new_price' => $newPrice,
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function priceActivity(int $productId)
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized']);
        }

        if ($productId < 1) {
            return $this->json(['success' => false, 'message' => 'Invalid product ID.']);
        }

        $db = \Config\Database::connect();

        if (!$db->tableExists('product_price_logs')) {
            return $this->json(['success' => true, 'logs' => []]);
        }

        $rows = $db->table('product_price_logs ppl')
            ->select('ppl.id, ppl.old_price, ppl.new_price, ppl.created_at, u.username, u.role, sd.first_name AS staff_first_name, sd.last_name AS staff_last_name, ad.first_name AS admin_first_name, ad.last_name AS admin_last_name')
            ->join('users u', 'u.id = ppl.user_id', 'left')
            ->join('staff_details sd', 'sd.user_id = u.id', 'left')
            ->join('admin_details ad', 'ad.user_id = u.id', 'left')
            ->where('ppl.product_id', $productId)
            ->orderBy('ppl.id', 'DESC')
            ->limit(20)
            ->get()
            ->getResultArray();

        $logs = array_map(static function (array $row): array {
            $role = ucfirst(strtolower((string) ($row['role'] ?? '')));
            $staffName = trim((string) (($row['staff_first_name'] ?? '') . ' ' . ($row['staff_last_name'] ?? '')));
            $adminName = trim((string) (($row['admin_first_name'] ?? '') . ' ' . ($row['admin_last_name'] ?? '')));
            
            $actor = '';
            if ($staffName !== '') {
                $actor = 'Staff ' . $staffName;
            } elseif ($adminName !== '') {
                $actor = 'Admin ' . $adminName;
            } else {
                $actor = (string) ($row['username'] ?? 'Unknown');
            }

            return [
                'id' => (int) ($row['id'] ?? 0),
                'old_price' => round((float) ($row['old_price'] ?? 0), 2),
                'new_price' => round((float) ($row['new_price'] ?? 0), 2),
                'created_at' => $row['created_at'] ?? null,
                'actor' => $actor,
            ];
        }, $rows);

        return $this->json(['success' => true, 'logs' => $logs]);
    }

    public function checkName()
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'exists' => false, 'message' => 'Unauthorized']);
        }

        $name = trim($this->request->getGet('name') ?? '');
        if ($name === '') {
            return $this->json(['success' => true, 'exists' => false]);
        }

        return $this->json([
            'success' => true,
            'exists'  => (new ProductModel())->productNameExists($name),
        ]);
    }

    public function generateBarcode()
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $barcode = '';
        for ($i = 0; $i < 12; $i++) {
            $barcode .= rand(0, 9);
        }

        return $this->json(['success' => true, 'barcode' => $barcode]);
    }

    public function save()
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $productModel = new ProductModel();
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $uploadedImages = [];
            $files = $this->request->getFileMultiple('itemImages');
            if ($files) {
                foreach ($files as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $this->buildUploadFileName($file, ROOTPATH . 'public/uploads/products');
                        $file->move(ROOTPATH . 'public/uploads/products', $newName);
                        $uploadedImages[] = $newName;
                    }
                }
            }

            $initialStock  = (int) ($this->request->getPost('stock') ?: 0);
            $lowStockAlert = $this->request->getPost('lowStockAlert') ?: 0;
            $itemName      = trim($this->request->getPost('itemName'));
            $productCode   = strtoupper(trim((string) $this->request->getPost('productCode')));
            $unitWeight    = trim((string) ($this->request->getPost('unitWeightGrams') ?? ''));
            $weightTolerance = trim((string) ($this->request->getPost('weightTolerancePercent') ?? ''));

            if ($productModel->productNameExists($itemName)) {
                throw new \Exception('A product named "' . $itemName . '" already exists.');
            }

            if ($productCode === '' || preg_match('/^VPA-[0-9]{3}$/', $productCode) !== 1) {
                throw new \Exception('Product code must follow VPA-000 format.');
            }

            if ($productModel->productCodeExists($productCode)) {
                throw new \Exception('A product with code "' . $productCode . '" already exists.');
            }

            if ($initialStock < 0) {
                throw new \Exception('Initial stock cannot be negative.');
            }

            if ($unitWeight === '' || !is_numeric($unitWeight) || (float) $unitWeight <= 0) {
                throw new \Exception('Unit weight (grams) is required and must be greater than 0.');
            }

            if ($weightTolerance !== '' && (!is_numeric($weightTolerance) || (float) $weightTolerance < 0 || (float) $weightTolerance > 100)) {
                throw new \Exception('Weight tolerance must be between 0 and 100.');
            }

            $productData = [
                'item_name'       => $itemName,
                'product_code'    => $productCode,
                'brand'           => $this->request->getPost('brand'),
                'category_id'     => $this->request->getPost('categoryId'),
                // Stock is synchronized from product_items serial rows.
                'stock'           => 0,
                'price'           => $this->request->getPost('price'),
                'cost'            => $this->request->getPost('cost'),
                'low_stock_alert' => $lowStockAlert,
                'unit_weight_grams' => round((float) $unitWeight, 3),
                'weight_tolerance_percent' => $weightTolerance === '' ? 3.00 : round((float) $weightTolerance, 2),
                'barcode'         => $this->request->getPost('barcode'),
                'description'     => $this->request->getPost('description'),
                'item_image'      => $uploadedImages[0] ?? null,
                'status'          => $productModel->getStockStatus(0, $lowStockAlert),
            ];

            if (!$productModel->insert($productData)) {
                $errors = $productModel->errors();
                $message = !empty($errors)
                    ? implode(' ', array_values($errors))
                    : 'Failed to save product.';
                throw new \Exception($message);
            }

            $productId = $productModel->getInsertID();

            if ($db->tableExists('product_items')) {
                $productItemModel = new ProductItemModel();
                if ($initialStock > 0) {
                    $productItemModel->createInStockItems($productId, $productCode, $initialStock);
                }
                $productItemModel->syncProductStock($productId);
            } else {
                $db->table('products')
                    ->where('product_id', $productId)
                    ->update([
                        'stock' => $initialStock,
                        'status' => $productModel->getStockStatus($initialStock, (int) $lowStockAlert),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
            }

            if (!empty($uploadedImages)) {
                $imageModel = new ProductImageModel();
                foreach ($uploadedImages as $idx => $imgName) {
                    $imageModel->insert([
                        'product_id'     => $productId,
                        'image_filename' => $imgName,
                        'sort_order'     => $idx,
                        'is_primary'     => $idx === 0 ? 1 : 0,
                    ]);
                }
            }

            $this->saveEliquidDetails($productId);
            $this->saveDisposableDetails($productId);
            $this->saveVapeKitDetails($productId);
            $this->saveDeviceDetails($productId);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            return $this->json(['success' => true, 'message' => 'Product added successfully', 'product_id' => $productId]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function view($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Product not found');
        }

        return view('admin/view-item', [
            'activeMenu'       => 'items',
            'product'          => $product,
            'categories'       => (new CategoryModel())->findAll(),
            'eliquidDetail'    => (new EliquidDetailModel())->where('product_id', $id)->first(),
            'disposableDetail' => (new DisposableDetailModel())->where('product_id', $id)->first(),
            'vapeKitDetail'    => (new VapeKitDetailModel())->where('product_id', $id)->first(),
            'productImages'    => (new ProductImageModel())->getImagesByProduct($id),
        ]);
    }

    public function updateImage(int $id)
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized']);
        }

        if ($id < 1) {
            return $this->json(['success' => false, 'message' => 'Invalid product ID.']);
        }

        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (!$product) {
            return $this->json(['success' => false, 'message' => 'Product not found.']);
        }

        $file = $this->request->getFile('itemImage');
        if (!$file || !$file->isValid()) {
            return $this->json(['success' => false, 'message' => 'Please select a valid image file.']);
        }

        if ($file->hasMoved()) {
            return $this->json(['success' => false, 'message' => 'Uploaded file is no longer available.']);
        }

        $ext = strtolower((string) $file->getClientExtension());
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowedExt, true)) {
            return $this->json(['success' => false, 'message' => 'Only JPG, JPEG, PNG, and WEBP files are allowed.']);
        }

        if ($file->getSize() > (5 * 1024 * 1024)) {
            return $this->json(['success' => false, 'message' => 'Image size must be 5MB or less.']);
        }

        $uploadDir = ROOTPATH . 'public/uploads/products';
        $newName = $this->buildUploadFileName($file, $uploadDir);

        $db = \Config\Database::connect();
        $imageModel = new ProductImageModel();

        try {
            $db->transBegin();

            $file->move($uploadDir, $newName);

            $updated = $db->table('products')
                ->where('product_id', $id)
                ->update([
                    'item_image' => $newName,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if ($updated === false) {
                throw new \RuntimeException('Failed to update product image.');
            }

            if ($db->tableExists('product_images')) {
                $db->table('product_images')
                    ->where('product_id', $id)
                    ->update(['is_primary' => 0]);

                $sortRow = $db->table('product_images')
                    ->selectMax('sort_order', 'max_sort')
                    ->where('product_id', $id)
                    ->get()
                    ->getRowArray();

                $nextSort = (int) ($sortRow['max_sort'] ?? 0) + 1;

                $inserted = $imageModel->insert([
                    'product_id' => $id,
                    'image_filename' => $newName,
                    'sort_order' => $nextSort,
                    'is_primary' => 1,
                ]);

                if ($inserted === false) {
                    $errors = $imageModel->errors();
                    throw new \RuntimeException(!empty($errors) ? implode(' ', array_values($errors)) : 'Failed to save image record.');
                }
            }

            $db->transCommit();

            return $this->json([
                'success' => true,
                'message' => 'Product image updated successfully.',
                'image_url' => base_url('uploads/products/' . $newName),
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    // ── Private helpers ──────────────────────────────────────────────────

    private function saveEliquidDetails(int $productId): void
    {
        $ml     = $this->request->getPost('liquidMl');
        $flavor = $this->request->getPost('liquidFlavor');

        if (!$ml || !$flavor) {
            return;
        }

        $model = new EliquidDetailModel();
        $data  = [
            'product_id'        => $productId,
            'ml'                => $ml,
            'flavor'            => $flavor,
            'nicotine_strength' => $this->request->getPost('liquidNicotine'),
            'manufactured_date' => $this->request->getPost('manufacturedDate') ?: null,
            'expiry_date'       => $this->request->getPost('expiryDate') ?: null,
        ];

        if (!$model->insert($data)) {
            throw new \Exception('Failed to save e-liquid details: ' . implode(', ', $model->errors()));
        }
    }

    private function saveDisposableDetails(int $productId): void
    {
        $puffCount = $this->request->getPost('puffCount');
        $flavor    = $this->request->getPost('disposableFlavor');

        if (!$puffCount || !$flavor) {
            return;
        }

        $model = new DisposableDetailModel();
        $data  = [
            'product_id'        => $productId,
            'puff_count'        => $puffCount,
            'flavor'            => $flavor,
            'manufactured_date' => $this->request->getPost('disposableManufacturedDate') ?: null,
            'expiry_date'       => $this->request->getPost('disposableExpiryDate') ?: null,
        ];

        if (!$model->insert($data)) {
            throw new \Exception('Failed to save disposable details: ' . implode(', ', $model->errors()));
        }
    }

    private function saveVapeKitDetails(int $productId): void
    {
        if (!$this->isSelectedCategoryLike('kit')) {
            return;
        }

        $color = $this->request->getPost('vapeKitColor');

        if (!$color) {
            return;
        }

        $model = new VapeKitDetailModel();
        $data  = [
            'product_id' => $productId,
            'color'      => $color,
        ];

        if (!$model->insert($data)) {
            throw new \Exception('Failed to save vape kit details: ' . implode(', ', $model->errors()));
        }
    }

    private function saveDeviceDetails(int $productId): void
    {
        if (!$this->isSelectedCategoryLike('device')) {
            return;
        }

        $color = trim((string) $this->request->getPost('deviceColor'));

        if ($color === '') {
            return;
        }

        $model = new DeviceDetailModel();
        $data  = [
            'product_id' => $productId,
            'color'      => $color,
        ];

        if (!$model->insert($data)) {
            throw new \Exception('Failed to save device details: ' . implode(', ', $model->errors()));
        }
    }

    private function isSelectedCategoryLike(string $keyword): bool
    {
        $categoryId = (int) $this->request->getPost('categoryId');
        if ($categoryId <= 0) {
            return false;
        }

        $category = (new CategoryModel())->find($categoryId);
        if (!$category || empty($category['category_name'])) {
            return false;
        }

        return strpos(strtolower((string) $category['category_name']), strtolower($keyword)) !== false;
    }

    /**
     * Use client filename for uploads and add numeric suffix on name collision.
     */
    private function buildUploadFileName(\CodeIgniter\HTTP\Files\UploadedFile $file, string $targetDir): string
    {
        $original = trim((string) $file->getClientName());
        $safeOriginal = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($original));

        if ($safeOriginal === '' || $safeOriginal === '.' || $safeOriginal === '..') {
            $ext = strtolower((string) $file->getClientExtension());
            return 'image_' . time() . ($ext ? '.' . $ext : '');
        }

        $ext = pathinfo($safeOriginal, PATHINFO_EXTENSION);
        $name = pathinfo($safeOriginal, PATHINFO_FILENAME);
        $candidate = $safeOriginal;
        $counter = 1;

        while (is_file(rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $candidate)) {
            $candidate = $name . '-' . $counter . ($ext !== '' ? '.' . $ext : '');
            $counter++;
        }

        return $candidate;
    }
}
