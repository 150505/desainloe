<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomItem extends Model
{
    protected $table = 'custom_items';

    protected $fillable = [
        // Nanti kita sesuaikan berdasarkan kolom tabel kamu
        'name',
        'email',
        'phone',
        'title',
        'description',
        'file',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];
}
