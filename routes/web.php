<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'index'])->name('store.index');

Route::get('/details/{id}', [StoreController::class, 'details'])->name('store.details');

Route::get('/cart', [CartController::class, 'userCart'])->name('store.cart')->middleware('auth');

Route::get('/shop', [StoreController::class, 'shop'])->name('store.shop');

Route::get('/checkout', [CartController::class, 'checkout'])->name('store.checkout')->middleware('auth');

Route::get('/dashboard', function () {
    return view('/admin/index');
});



Route::prefix('admin')->group(function () {
    Route::resource('brands', BrandController::class);
    Route::resource('addresses', AddressController::class);
    Route::resource('carts', CartController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('coupons', CouponController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('products', ProductController::class);
    Route::resource('product-variants', ProductVariantController::class);
});



require __DIR__.'/auth.php';
