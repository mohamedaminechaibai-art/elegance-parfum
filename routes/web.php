<?php

use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/set', [CartController::class, 'set'])->name('cart.set');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/order', [OrderController::class, 'store'])->name('order.store');

// Admin: login has a human check and a single try.
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.store');

Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/statistics', [AdminController::class, 'statistics'])->name('admin.statistics');
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::post('/admin/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    Route::post('/admin/delivery', [AdminController::class, 'updateDelivery'])->name('admin.delivery.update');
    Route::post('/admin/orders/{order}/confirm', [AdminController::class, 'confirmOrder'])->name('admin.orders.confirm');
    Route::post('/admin/orders/{order}/status', [AdminController::class, 'setOrderStatus'])->name('admin.orders.status');
    Route::post('/admin/orders/{order}/done', [AdminController::class, 'markDelivered'])->name('admin.orders.done');
    Route::post('/admin/orders/{order}/cancel', [AdminController::class, 'cancelOrder'])->name('admin.orders.cancel');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});