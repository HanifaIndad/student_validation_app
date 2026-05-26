<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class InventoryReportController extends BaseController
{
    public function inventoryReport()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/unauthorized');
        }

        $db = \Config\Database::connect();
        $productModel = new ProductModel();

        // Summary stats
        $totalProducts  = $productModel->countAll();
        $inStock        = $productModel->where('status', 'in_stock')->countAllResults();
        $lowStock       = $productModel->where('status', 'low_stock')->countAllResults();
        $outOfStock     = $productModel->where('status', 'out_of_stock')->countAllResults();
        $totalStockValue = (float) $db->query('SELECT SUM(stock * price) AS value FROM products')->getRow()->value;

        // All products with category
        $products = $db->table('products')
            ->select('products.*, categories.category_name')
            ->join('categories', 'categories.category_id = products.category_id', 'left')
            ->orderBy('products.stock', 'ASC')
            ->get()->getResultArray();

        // Stock by category
        $byCategory = $db->table('products')
            ->select('categories.category_name, COUNT(*) as total_items, SUM(products.stock) as total_stock')
            ->join('categories', 'categories.category_id = products.category_id', 'left')
            ->groupBy('products.category_id')
            ->orderBy('total_stock', 'DESC')
            ->get()->getResultArray();

        // Recent restock logs
        $restockLogs = $db->table('restock_logs')
            ->select('restock_logs.*, products.item_name, CONCAT(sd.first_name, " ", sd.last_name) AS staff_name')
            ->join('products', 'products.product_id = restock_logs.product_id', 'left')
            ->join('staff_details sd', 'sd.user_id = restock_logs.user_id', 'left')
            ->orderBy('restock_logs.created_at', 'DESC')
            ->limit(20)
            ->get()->getResultArray();

        return view('admin/reports/inventory', [
            'activeMenu'      => 'inventory_report',
            'totalProducts'   => $totalProducts,
            'inStock'         => $inStock,
            'lowStock'        => $lowStock,
            'outOfStock'      => $outOfStock,
            'totalStockValue' => $totalStockValue,
            'products'        => $products,
            'byCategory'      => $byCategory,
            'restockLogs'     => $restockLogs,
        ]);
    }
}
