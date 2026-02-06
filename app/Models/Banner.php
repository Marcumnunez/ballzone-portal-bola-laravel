<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    // Tambahkan baris ini ya Beb!
    protected $fillable = [
        'title',
        'image',
        'link',
        'is_active',
    ];
}