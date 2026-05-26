<?php

namespace App\Models;

use CodeIgniter\Model;

class DisposableDetailModel extends Model
{
    protected $table            = 'disposable_details';
    protected $primaryKey       = 'disposable_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'product_id',
        'puff_count',
        'flavor',
        'manufactured_date',
        'expiry_date'
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'product_id'        => 'required|integer',
        'puff_count'        => 'required|min_length[2]|max_length[50]',
        'flavor'            => 'required|min_length[5]|max_length[500]',
        'manufactured_date' => 'permit_empty|valid_date',
        'expiry_date'       => 'permit_empty|valid_date',
    ];

    protected $validationMessages = [
        'puff_count' => [
            'required'   => 'Puff count is required',
            'min_length' => 'Puff count must be at least 2 characters',
            'max_length' => 'Puff count cannot exceed 50 characters'
        ],
        'flavor' => [
            'required'   => 'Flavor is required',
            'min_length' => 'Flavor must be at least 5 characters',
            'max_length' => 'Flavor cannot exceed 500 characters'
        ],
        'manufactured_date' => [
            'required'   => 'Manufactured date is required',
            'valid_date' => 'Manufactured date must be a valid date'
        ],
        'expiry_date' => [
            'required'   => 'Expiry date is required',
            'valid_date' => 'Expiry date must be a valid date'
        ]
    ];
}
