<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturnItemModel extends Model
{
    protected $table = 'return_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'return_id',
        'transaction_item_id',
        'product_id',
        'quantity',
        'condition',
        'resolution',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'return_id' => 'required|integer',
        'transaction_item_id' => 'required|integer',
        'product_id' => 'required|integer',
        'quantity' => 'required|integer|greater_than[0]',
        'condition' => 'required|in_list[damaged]',
        'resolution' => 'required|in_list[replaced,disposed]',
    ];
}