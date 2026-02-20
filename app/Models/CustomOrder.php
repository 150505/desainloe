<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    protected $fillable = [
        'product',
        'size',
        'color',
        'qty',
        'note',
        'file',
        'status',
    ];
}
