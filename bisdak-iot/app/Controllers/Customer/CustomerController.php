<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ProductImageModel;

class CustomerController extends BaseController
{
    public function homePage(): string
    {
        $data = [
            'categories'   => model(CategoryModel::class)->findAll(),
            'newArrivals'  => model(ProductModel::class)->getNewArrivals(5),
            'bestSellers'  => model(ProductModel::class)->getBestSellers(5),
        ];

        return view('customer/homepage', $data);
    }

    public function refundPolicy(): string
    {
        return view('customer/refund-policy');
    }

    public function terms(): string
    {
        return view('customer/terms');
    }

    public function newArrivals(): string
    {
        $data = [
            'products' => model(ProductModel::class)->getNewArrivals(24),
        ];

        return view('customer/new-arrivals', $data);
    }

    public function productDetail($id)
    {
        $productModel = model(ProductModel::class);
        $product = $productModel->getProductWithCategory($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Product not found');
        }

        return view('customer/product-detail', [
            'product'         => $product,
            'productImages'   => (new ProductImageModel())->getImagesByProduct($id),
            'relatedProducts' => model(ProductModel::class)
                                    ->select('products.*, categories.category_name')
                                    ->join('categories', 'categories.category_id = products.category_id')
                                    ->where('products.category_id', $product['category_id'])
                                    ->where('products.product_id !=', $id)
                                    ->where('products.status !=', 'out_of_stock')
                                    ->limit(5)
                                    ->findAll(),
        ]);
    }

    /**
     * Search products by name or category
     */
    public function search(): string
    {
        $query = $this->request->getGet('q');
        $results = [];

        if (!empty($query)) {
            $query = trim($query);
            $productModel = model(ProductModel::class);

            // Search in products by name or description
            $results = $productModel
                ->like('item_name', $query)
                ->orLike('description', $query)
                ->findAll();
        }

        $data = [
            'query' => $query,
            'results' => $results,
            'resultCount' => count($results),
        ];

        return view('layouts/partials/search_results', $data);
    }

    /**
     * Live search API endpoint (for AJAX)
     */
    public function liveSearch()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid request']);
        }

        $query = $this->request->getGet('q');

        if (empty($query) || strlen($query) < 2) {
            return $this->response->setJSON(['results' => []]);
        }

        $query = trim(preg_replace('/\s+/', ' ', (string) $query));
        $terms = array_values(array_filter(explode(' ', $query)));

        if (count($terms) === 0) {
            return $this->response->setJSON(['results' => []]);
        }

        $productModel = model(ProductModel::class);

        // Get top 5 matching products using token-based matching for better tolerance.
        $builder = $productModel
            ->select('product_id, item_name, price, item_image, category_id, brand')
            ->groupStart()
                ->where('status !=', 'out_of_stock')
                ->orWhere('status', null)
            ->groupEnd();

        foreach ($terms as $term) {
            $builder->groupStart()
                ->like('item_name', $term)
                ->orLike('brand', $term)
                ->groupEnd();
        }

        $results = $builder
            ->orderBy('item_name', 'ASC')
            ->limit(5)
            ->findAll();

        // Format results for display
        $formatted = array_map(function ($product) {
            return [
                'id' => $product['product_id'],
                'name' => $product['item_name'],
                'price' => '₱' . number_format((float) ($product['price'] ?? 0), 2),
                'image' => !empty($product['item_image'])
                    ? base_url('uploads/products/' . $product['item_image'])
                    : 'https://placehold.co/100x100',
                'url' => base_url('customer/product/' . $product['product_id']),
            ];
        }, $results);

        return $this->response->setJSON(['results' => $formatted]);
    }
}
