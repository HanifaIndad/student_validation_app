<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class DisposableController extends BaseController
{
    public function disposable(): string
    {
        $data = [
            'products' => model(ProductModel::class)
                ->select('products.*, categories.category_name, disposable_details.puff_count, disposable_details.flavor as disposable_flavor')
                ->join('categories', 'categories.category_id = products.category_id')
                ->join('disposable_details', 'disposable_details.product_id = products.product_id', 'left')
                ->where('categories.category_slug', 'disposable-vapes')
                ->orderBy('products.created_at', 'DESC')
                ->findAll(),
        ];

        return view('customer/disposable', $data);
    }
}