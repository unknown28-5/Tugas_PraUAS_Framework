<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

// ===== HALAMAN PENGUNJUNG =====
Route::get('/', [NewsController::class, 'home'])->name('home');
Route::get('/berita/{post:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/kategori/{category:slug}', [NewsController::class, 'category'])->name('news.category');

// ===== HALAMAN ADMIN =====
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('posts', PostController::class)->except('show');
    });