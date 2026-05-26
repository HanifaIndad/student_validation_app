<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crud extends Model
{
    protected $table = 'user';

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'qualification',
    ];
}
