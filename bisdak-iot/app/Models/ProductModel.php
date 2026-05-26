<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'product_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'item_name',
        'product_code',
        'brand',
        'category_id',
        'stock',
        'price',
        'cost',
        'status', // 'in_stock', 'low_stock', 'out_of_stock'
        'low_stock_alert',
        'unit_weight_grams',
        'weight_tolerance_percent',
        'load_cell_platform',
        'barcode',
        'description',
        'item_image'
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'item_name'    => 'required|min_length[3]|max_length[255]',
        'product_code' => 'permit_empty|regex_match[/^VPA-[0-9]{3}$/]',
        'category_id'  => 'required|integer',
        'stock'        => 'permit_empty|integer',
        'price'        => 'required|decimal',
        'cost'         => 'permit_empty|decimal',
        'unit_weight_grams' => 'permit_empty|decimal',
        'weight_tolerance_percent' => 'permit_empty|decimal',
        'load_cell_platform' => 'permit_empty|max_length[30]',
    ];

    protected $validationMessages = [
        'item_name' => [
            'required'   => 'Item name is required',
            'min_length' => 'Item name must be at least 3 characters',
            'max_length' => 'Item name cannot exceed 255 characters'
        ],
        'product_code' => [
            'regex_match' => 'Product code must follow VPA-000 format.'
        ],
        'category_id' => [
            'required' => 'Category is required',
            'integer'  => 'Invalid category'
        ],
        'price' => [
            'required' => 'Price is required',
            'decimal'  => 'Price must be a valid decimal number'
        ]
    ];

    // Get products with category information
    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.category_name, eliquid_details.ml, eliquid_details.flavor as eliquid_flavor, disposable_details.puff_count, disposable_details.flavor as disposable_flavor')
                    ->join('categories', 'categories.category_id = products.category_id')
                    ->join('eliquid_details', 'eliquid_details.product_id = products.product_id', 'left')
                    ->join('disposable_details', 'disposable_details.product_id = products.product_id', 'left')
                    ->orderBy('products.created_at', 'DESC')
                    ->findAll();
    }

    // Get products with category and extended detail fields used by cashier item view.
    public function getProductsWithExtendedDetails(): array
    {
        return $this->select('products.*, categories.category_name,
                eliquid_details.ml,
                eliquid_details.flavor as eliquid_flavor,
                eliquid_details.nicotine_strength,
                eliquid_details.manufactured_date as eliquid_manufactured_date,
                eliquid_details.expiry_date as eliquid_expiry_date,
                disposable_details.puff_count,
                disposable_details.flavor as disposable_flavor,
                disposable_details.manufactured_date as disposable_manufactured_date,
                disposable_details.expiry_date as disposable_expiry_date,
                vape_kit_details.color as vapekit_color,
                device_details.color as device_color')
            ->join('categories', 'categories.category_id = products.category_id')
            ->join('eliquid_details', 'eliquid_details.product_id = products.product_id', 'left')
            ->join('disposable_details', 'disposable_details.product_id = products.product_id', 'left')
            ->join('vape_kit_details', 'vape_kit_details.product_id = products.product_id', 'left')
            ->join('device_details', 'device_details.product_id = products.product_id', 'left')
            ->orderBy('products.created_at', 'DESC')
            ->findAll();
    }

    // Get single product with category and related details
    public function getProductWithCategory($id)
    {
        $product = $this->select('products.*, categories.category_name')
                        ->join('categories', 'categories.category_id = products.category_id')
                        ->where('products.product_id', $id)
                        ->first();
        
        if ($product) {
            $eliquidDetails = (new \App\Models\EliquidDetailModel())->where('product_id', $id)->first();
            if ($eliquidDetails) {
                $product['eliquid_details'] = $eliquidDetails;
            }
            
            $disposableDetails = (new \App\Models\DisposableDetailModel())->where('product_id', $id)->first();
            if ($disposableDetails) {
                $product['disposable_details'] = $disposableDetails;
            }

            $vapeKitDetails = (new \App\Models\VapeKitDetailModel())->where('product_id', $id)->first();
            if ($vapeKitDetails) {
                $product['vapekit_details'] = $vapeKitDetails;
            }
        }
        
        return $product;
    }
    
    // Get stock status based on stock and low stock alert level
    public function getStockStatus($stock, $lowLevel)
    {
        if ($stock == 0) {
            return 'out_of_stock';
        }

        if ($stock <= $lowLevel) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    // Check if barcode exists
    public function barcodeExists($barcode, $excludeId = null)
    {
        $builder = $this->where('barcode', $barcode);
        if ($excludeId) $builder->where('product_id !=', $excludeId);
        return $builder->countAllResults() > 0;
    }

    // Check if a product with the same name already exists
    public function productNameExists(string $name, ?int $excludeId = null): bool
    {
        $builder = $this->where('LOWER(item_name)', strtolower(trim($name)));
        if ($excludeId) $builder->where('product_id !=', $excludeId);
        return $builder->countAllResults() > 0;
    }

    public function productCodeExists(string $code, ?int $excludeId = null): bool
    {
        $builder = $this->where('UPPER(product_code)', strtoupper(trim($code)));
        if ($excludeId) {
            $builder->where('product_id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }

    // Get low stock products
    public function getLowStockProducts()
    {
        return $this->select('products.*, categories.category_name')
                    ->join('categories', 'categories.category_id = products.category_id')
                    ->where('products.stock <=', 'products.low_stock_alert', false)
                    ->where('products.low_stock_alert IS NOT NULL')
                    ->orderBy('products.stock', 'ASC')
                    ->findAll();
    }

    // Get newest products for the homepage "New Arrivals" section
    public function getNewArrivals(int $limit = 5): array
    {
        return $this->select('products.*, categories.category_name, categories.category_slug')
                    ->join('categories', 'categories.category_id = products.category_id')
                    ->where('products.status !=', 'out_of_stock')
                    ->orderBy('products.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getBestSellers(int $limit = 5): array
    {
        $db = \Config\Database::connect();
        return $db->table('reservation_items ri')
                  ->select('p.product_id, p.item_name, p.price, p.item_image, p.status, p.brand, c.category_name, SUM(ri.quantity) AS total_sold')
                  ->join('products p', 'p.product_id = ri.product_id')
                  ->join('categories c', 'c.category_id = p.category_id')
                  ->groupBy('ri.product_id')
                  ->orderBy('total_sold', 'DESC')
                  ->limit($limit)
                  ->get()
                  ->getResultArray();
    }
}
