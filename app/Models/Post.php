<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'content', 'image', 
        'is_published', 'published_at', 'meta_title', 
        'meta_description', 'meta_keywords'
    ];

    // Tambahkan ini ya Beb!
    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}