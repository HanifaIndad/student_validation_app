<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class EJuiceController extends BaseController
{
    public function eJuice(): string
    {
        $data = [
            'products' => model(ProductModel::class)
                ->select('products.*, categories.category_name, eliquid_details.ml, eliquid_details.flavor as eliquid_flavor')
                ->join('categories', 'categories.category_id = products.category_id')
                ->join('eliquid_details', 'eliquid_details.product_id = products.product_id', 'left')
                ->where('categories.category_slug', 'e-liquids')
                ->orderBy('products.created_at', 'DESC')
                ->findAll(),
        ];

        return view('customer/e-juice', $data);
    }
}
