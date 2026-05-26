<?php

namespace App\Models;

use CodeIgniter\Model;

class ShelfReadingModel extends Model
{
    protected $table            = 'shelf_readings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'shelf1_weight',
        'shelf1_stocks',
        'shelf2_weight',
        'shelf2_stocks',
        'request_id',
        'source_device',
    ];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    public function getLatest()
    {
        return $this->orderBy('id', 'DESC')->first();
    }

    public function getHistory(int $limit = 50)
    {
        return $this->orderBy('id', 'DESC')->findAll($limit);
    }
}
