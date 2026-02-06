<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// 1. Halaman Utama (Menampilkan daftar berita)
Route::get('/', [PostController::class, 'index'])->name('home');

// 2. Halaman Detail Berita (Saat judul berita diklik)
Route::get('/post/{slug}', [PostController::class, 'show'])->name('post.show');