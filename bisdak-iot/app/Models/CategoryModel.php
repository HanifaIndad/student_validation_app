<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'category_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'category_name',
        'category_slug',
        'category_image',
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'category_name'  => 'required|min_length[3]|max_length[100]',
        'category_slug'  => 'required|min_length[3]|max_length[150]|is_unique[categories.category_slug,category_id,{category_id}]',
        'category_image' => 'permit_empty|max_length[500]',
    ];

    protected $validationMessages = [
        'category_name' => [
            'required'   => 'Category name is required.',
            'min_length' => 'Category name must be at least 3 characters.',
            'max_length' => 'Category name cannot exceed 100 characters.',
        ],
        'category_slug' => [
            'required'   => 'Slug is required.',
            'min_length' => 'Slug must be at least 3 characters.',
            'max_length' => 'Slug cannot exceed 150 characters.',
            'is_unique'  => 'This slug is already in use.',
        ],
        'category_image' => [
            'max_length' => 'Image path cannot exceed 500 characters.',
        ],
    ];

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function findBySlug(string $slug): array|null
    {
        return $this->where('category_slug', $slug)->first();
    }
}