<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('shop.show');

Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout/shipping', [ShopController::class, 'shipping'])->name('checkout.shipping');
Route::post('/checkout/shipping', [ShopController::class, 'storeShipping'])->name('checkout.shipping.store');
Route::get('/checkout/payment', [ShopController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/payment', [ShopController::class, 'placeOrder'])->name('checkout.payment.store');
Route::get('/checkout/thank-you', [ShopController::class, 'thankYou'])->name('checkout.thank-you');

require __DIR__.'/admin.php';
