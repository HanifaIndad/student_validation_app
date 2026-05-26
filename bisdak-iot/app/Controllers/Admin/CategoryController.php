<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    private function json(array $payload): \CodeIgniter\HTTP\Response
    {
        return $this->response->setJSON(
            array_merge($payload, ['csrf_token' => csrf_hash()])
        );
    }

    public function categoryManagement()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $categories = $this->categoryModel->orderBy('created_at', 'DESC')->findAll();

        // Single query for all item counts instead of N+1
        $rows = \Config\Database::connect()
            ->table('products')
            ->select('category_id, COUNT(*) as cnt')
            ->groupBy('category_id')
            ->get()
            ->getResultArray();

        $itemCounts = array_column($rows, 'cnt', 'category_id');

        return view('admin/category', [
            'activeMenu' => 'categories',
            'categories' => $categories,
            'itemCounts' => $itemCounts,
        ]);
    }

    public function save()
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized access']);
        }

        $categoryId   = $this->request->getPost('categoryId');
        $categoryName = trim($this->request->getPost('categoryName'));
        $categorySlug = trim($this->request->getPost('categorySlug'));

        if (empty($categorySlug)) {
            $categorySlug = url_title($categoryName, '-', true);
        }

        // Ensure slug is unique (exclude current row on edit)
        $slugCheck = $this->categoryModel->where('category_slug', $categorySlug);
        if (!empty($categoryId)) {
            $slugCheck->where('category_id !=', $categoryId);
        }
        if ($slugCheck->first()) {
            $categorySlug .= '-' . time();
        }

        // Check duplicate name
        $nameCheck = $this->categoryModel->where('category_name', $categoryName);
        if (!empty($categoryId)) {
            $nameCheck->where('category_id !=', $categoryId);
        }
        if ($nameCheck->first()) {
            return $this->json(['success' => false, 'message' => 'Category name already exists']);
        }

        // Handle image upload
        $imageName = null;
        $image     = $this->request->getFile('categoryImage');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/categories', $imageName);
        }

        $data = [
            'category_name' => $categoryName,
            'category_slug' => $categorySlug,
        ];
        if ($imageName) {
            $data['category_image'] = $imageName;
        }

        $this->categoryModel->skipValidation(true);

        $ok = empty($categoryId)
            ? $this->categoryModel->insert($data)
            : $this->categoryModel->update($categoryId, $data);

        if ($ok) {
            $verb = empty($categoryId) ? 'added' : 'updated';
            return $this->json(['success' => true, 'message' => "Category {$verb} successfully"]);
        }

        return $this->json([
            'success' => false,
            'message' => 'Failed to save category: ' . implode(', ', $this->categoryModel->errors()),
        ]);
    }

    public function delete($categoryId)
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized access']);
        }

        $category = $this->categoryModel->find($categoryId);
        if (!$category) {
            return $this->json(['success' => false, 'message' => 'Category not found']);
        }

        $itemCount = \Config\Database::connect()
            ->table('products')
            ->where('category_id', $categoryId)
            ->countAllResults();

        if ($itemCount > 0) {
            return $this->json([
                'success' => false,
                'message' => "Cannot delete category. It has {$itemCount} product(s) associated with it.",
            ]);
        }

        if ($this->categoryModel->delete($categoryId)) {
            return $this->json(['success' => true, 'message' => 'Category deleted successfully']);
        }

        return $this->json(['success' => false, 'message' => 'Failed to delete category']);
    }
}
