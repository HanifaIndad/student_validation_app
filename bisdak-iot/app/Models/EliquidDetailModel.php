<?php

namespace App\Models;

use CodeIgniter\Model;

class EliquidDetailModel extends Model
{
    protected $table            = 'eliquid_details';
    protected $primaryKey       = 'eliquid_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'product_id',
        'ml',
        'flavor',
        'nicotine_strength',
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
        'ml'                => 'required|integer',
        'flavor'            => 'required|min_length[2]|max_length[100]',
        'nicotine_strength' => 'permit_empty|max_length[20]',
        'manufactured_date' => 'permit_empty|valid_date',
        'expiry_date'       => 'permit_empty|valid_date'
    ];

    protected $validationMessages = [
        'ml' => [
            'required' => 'E-Liquid volume is required',
            'integer'  => 'E-Liquid volume must be a number'
        ],
        'flavor' => [
            'required'   => 'Flavor is required',
            'min_length' => 'Flavor must be at least 2 characters',
            'max_length' => 'Flavor cannot exceed 100 characters'
        ],
        'manufactured_date' => [
            'required'   => 'Manufactured date is required',
            'valid_date' => 'Invalid manufactured date'
        ],
        'expiry_date' => [
            'required'   => 'Expiry date is required',
            'valid_date' => 'Invalid expiry date'
        ]
    ];
}