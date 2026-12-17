<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/users', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::get('/admin/sales', [AdminController::class, 'sales'])
        ->name('admin.sales');
});

Route::middleware('auth')->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}/checkout', [OrderController::class, 'show'])
        ->name('orders.checkout');

    Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])
        ->name('orders.payment');
    
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])
        ->name('orders.pay');

    Route::get('/orders/{order}/success', [OrderController::class, 'success'])
        ->name('orders.success');
});

require __DIR__ . '/auth.php';
