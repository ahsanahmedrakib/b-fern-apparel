<?php

use App\Features\Products\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/products/{category}', [ProductController::class, 'show'])
    ->whereIn('category', array_keys(config('products.categories')))
    ->name('products.show');
