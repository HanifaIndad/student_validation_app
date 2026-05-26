<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class VapeKitsController extends BaseController
{
    public function vapeKits(): string
    {
        $data = [
            'products' => model(ProductModel::class)
                ->select('products.*, categories.category_name')
                ->join('categories', 'categories.category_id = products.category_id')
                ->where('categories.category_slug', 'vape-kits')
                ->orderBy('products.created_at', 'DESC')
                ->findAll(),
        ];

        return view('customer/vape-kits', $data);
    }
}
