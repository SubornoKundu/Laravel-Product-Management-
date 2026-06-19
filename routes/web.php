<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Root → Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');

// ── Category Routes ──────────────────────────────────────────────
Route::get('/categories',                 [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create',          [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories/store',          [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{category}',      [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}',   [CategoryController::class, 'destroy'])->name('categories.destroy');

// ── Product Routes ───────────────────────────────────────────────
Route::get('/products',                [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search',         [ProductController::class, 'search'])->name('products.search');
Route::get('/products/create',         [ProductController::class, 'create'])->name('products.create');
Route::post('/products/store',         [ProductController::class, 'store'])->name('products.store');
Route::get('/products/confirmation',   [ProductController::class, 'confirmation'])->name('products.confirmation');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}',      [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}',   [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/api/products/{id}',       [ProductController::class, 'apiShow'])->name('products.api');
Route::get('/products/{id}',           [ProductController::class, 'show'])->name('products.show');
