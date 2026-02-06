<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingSeo extends Model
{
    // Pastikan variabel ini ada dan namanya tepat 'fillable'
    protected $fillable = [
    'site_name',
    'meta_title',
    'meta_description',
    'keywords',
    'favicon',
];
}