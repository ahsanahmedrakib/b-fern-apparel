<?php

use App\Features\Admin\Http\Controllers\AdminController;
use App\Features\Admin\Http\Controllers\Auth\LoginController;
use App\Features\Admin\Http\Controllers\DashboardController;
use App\Features\Admin\Http\Controllers\MessageController;
use App\Features\Admin\Http\Controllers\ProductController;
use App\Features\Admin\Http\Controllers\TeamMemberController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('admins', [AdminController::class, 'index'])->name('admins.index');
        Route::post('admins', [AdminController::class, 'store'])->name('admins.store');
        Route::put('admins/password', [AdminController::class, 'updatePassword'])->name('admins.password.update');
        Route::delete('admins/{admin}', [AdminController::class, 'destroy'])->name('admins.destroy');

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{contactMessage}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{contactMessage}/read', [MessageController::class, 'toggleRead'])->name('messages.read');
        Route::delete('messages/{contactMessage}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('team', [TeamMemberController::class, 'index'])->name('team.index');
        Route::post('team', [TeamMemberController::class, 'store'])->name('team.store');
        Route::post('team/{teamMember}/toggle-active', [TeamMemberController::class, 'toggleActive'])->name('team.toggle-active');
        Route::put('team/{teamMember}', [TeamMemberController::class, 'update'])->name('team.update');
        Route::delete('team/{teamMember}', [TeamMemberController::class, 'destroy'])->name('team.destroy');

        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::get('products/{product}/gallery', [ProductController::class, 'gallery'])->name('products.gallery');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::post('products/{product}/toggle-active', [ProductController::class, 'toggleActive'])->name('products.toggle-active');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::post('products/{product}/images', [ProductController::class, 'storeImage'])->name('products.images.store');
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');
    });
});
