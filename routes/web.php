<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\MockAuthController;
use App\Http\Controllers\ProductViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductViewController::class, 'index']);

Route::resource('products', ProductViewController::class)->only(['index', 'show']);
Route::get('/products/{product:url_path}', [ProductViewController::class, 'show'])->name('products.show');

Route::post('/cart/add', [CartController::class, 'addProduct'])->name('cart.addProduct');
Route::put('/cart/update', [CartController::class, 'updateProduct'])->name('cart.updateProduct');
Route::delete('/cart/delete', [CartController::class, 'deleteProduct'])->name('cart.deleteProduct');
Route::delete('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
Route::get('/cart/get', [CartController::class, 'getCart'])->name('cart.get');

Route::get('/mock-login', MockAuthController::class);
Route::get('/logout', LogoutController::class)->name('logout');
