<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
public function index(Request $request)
{
    $query = Post::where('is_published', true);

    // Filter berdasarkan Pencarian (sudah ada)
    if ($request->has('search')) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('content', 'like', '%' . $request->search . '%');
        });
    }

    // TAMBAHKAN INI: Filter berdasarkan Kategori
    if ($request->has('category')) {
        $query->whereHas('category', function($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    $posts = $query->latest()->get();
    $banners = \App\Models\Banner::where('is_active', true)->get();
    
    // Kita juga ambil semua kategori untuk ditampilkan di menu
    $categories = \App\Models\Category::all();

    return view('welcome', compact('posts', 'banners', 'categories'));
}
    // TAMBAHKAN FUNGSI INI BEB!
    public function show($slug)
    {
        // Mencari berita berdasarkan slug-nya
        $post = Post::where('slug', $slug)->firstOrFail(); 
        
        // Mengirim data berita ke file post-detail.blade.php
        return view('post-detail', compact('post'));
    }

    
}