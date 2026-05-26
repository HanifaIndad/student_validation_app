<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationItemModel extends Model
{
    protected $table            = 'reservation_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'reservation_id',
        'product_id',
        'product_name',
        'quantity',
        'unit_price',
        'subtotal',
        'serial_numbers',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
