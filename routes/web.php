<?php

use App\Http\Controllers\ShopController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('shop');
Route::post('/cart/add/{id}', [ShopController::class, 'addCart'])->name('cart.add');
Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
Route::get('/cart/remove/{id}', [ShopController::class, 'removeCart'])->name('cart.remove');
Route::post('/checkout', [ShopController::class, 'checkout'])->name('checkout');
Route::get('/orders', [ShopController::class, 'orders'])->name('orders');

Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.check');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::get('/admin/products', [AdminProductController::class, 'index'])->name('admin.products');
Route::get('/admin/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
Route::post('/admin/products/store', [AdminProductController::class, 'store'])->name('admin.products.store');

Route::get('/admin/products/edit/{id}', [AdminProductController::class, 'edit'])->name('admin.products.edit');
Route::post('/admin/products/update/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');

Route::get('/admin/products/delete/{id}', [AdminProductController::class, 'delete'])->name('admin.products.delete');