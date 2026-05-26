<?php

namespace App\Models;

use CodeIgniter\Model;

class VapeKitDetailModel extends Model
{
    protected $table            = 'vape_kit_details';
    protected $primaryKey       = 'vapekit_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'product_id',
        'color',
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'product_id' => 'required|integer',
        'color'      => 'required|max_length[255]',
    ];

    protected $validationMessages = [
        'product_id' => [
            'required' => 'Product is required',
            'integer'  => 'Product ID must be a valid integer',
        ],
        'color' => [
            'required'   => 'Color is required',
            'max_length' => 'Color cannot exceed 255 characters',
        ],
    ];
}
