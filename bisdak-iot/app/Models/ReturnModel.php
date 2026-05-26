<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturnModel extends Model
{
    protected $table = 'returns';
    protected $primaryKey = 'return_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'return_ref',
        'transaction_id',
        'user_id',
        'type',
        'action',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'return_ref' => 'required|is_unique[returns.return_ref]',
        'transaction_id' => 'required|integer',
        'user_id' => 'required|integer',
        'type' => 'required|in_list[damaged]',
        'action' => 'required|in_list[replace,discard]',
    ];
}