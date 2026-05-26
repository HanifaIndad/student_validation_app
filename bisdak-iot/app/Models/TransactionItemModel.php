<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionItemModel extends Model
{
    protected $table = 'transaction_items';
    protected $primaryKey = 'item_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'transaction_id',
        'product_id',
        'product_name',
        'quantity',
        'unit_price',
        'subtotal',
        'serial_numbers'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'transaction_id' => 'required|integer',
        'product_id' => 'required|integer',
        'product_name' => 'required|max_length[255]',
        'quantity' => 'required|integer|greater_than[0]',
        'unit_price' => 'required|decimal',
        'subtotal' => 'required|decimal'
    ];

    protected $validationMessages = [
        'quantity' => [
            'greater_than' => 'Quantity must be greater than 0'
        ]
    ];
}
