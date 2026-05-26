<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes   = false;

    // Allowed fields for insert/update
    protected $allowedFields = [
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username,id,{id}]',
        'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'role'     => 'required|in_list[admin,cashier,customer]',
    ];

    protected $validationMessages = [
        'username' => ['is_unique' => 'Username already exists.'],
        'email'    => ['is_unique' => 'Email already exists.'],
    ];
}
