<?php

namespace App\Models;

use CodeIgniter\Model;

class DamagedItemModel extends Model
{
    protected $table = 'damaged_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'product_id',
        'quantity',
        'source',
        'notes',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'product_id' => 'required|integer',
        'quantity' => 'required|integer|greater_than[0]',
        'source' => 'required|in_list[return]',
    ];
}