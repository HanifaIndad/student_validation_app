<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class ItemController extends BaseController
{
    public function viewItems()
    {
        if (session()->get('role') !== 'cashier') {
            return redirect()->to('/login');
        }

        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();

        $products = $productModel->getProductsWithExtendedDetails();
        $categories = $categoryModel->findAll();

        return view('cashier/items', [
            'activeMenu' => 'view_items',
            'products' => $products,
            'categories' => $categories
        ]);
    }
}
