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
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CarouselImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'index'])->name('store.index');

Route::get('/details/{id}', [StoreController::class, 'details'])->name('store.details');

Route::get('/cart', [CartController::class, 'userCart'])->name('store.cart');

Route::get('/shop', [StoreController::class, 'shop'])->name('store.shop');

Route::get('/checkout', [CartController::class, 'checkout'])->name('store.checkout')->middleware('auth');

// Apply coupon route
Route::post('/apply-coupon', [CartController::class, 'applyCoupon'])->name('store.apply-coupon');

// Place order route (store)
Route::post('/place-order', [OrderController::class, 'placeorder'])->name('store.placeorder')->middleware('auth');

// My orders (store-facing)
Route::get('/my-orders', [OrderController::class, 'myorders'])->name('store.myorders');

// View single order (store-facing)
Route::get('/order/{order}', [OrderController::class, 'show'])->name('store.order.show')->middleware('auth');

// Payment page
Route::get('/payment/{order}', [OrderController::class, 'payment'])->name('store.payment')->middleware('auth');

// Payment callback
Route::post('/payment/callback', [OrderController::class, 'paymentCallback'])->name('store.payment.callback')->middleware('auth');

// Download invoice
Route::get('/order/{order}/invoice', [OrderController::class, 'downloadInvoice'])->name('store.invoice.download')->middleware('auth');

// Store-facing address routes (use blades, not JSON/AJAX)
Route::post('/address', [AddressController::class, 'saveAddress'])->name('store.address.save')->middleware('auth');
Route::put('/address/{id}', [AddressController::class, 'updateAddress'])->name('store.address.update')->middleware('auth');

// Add to cart route
Route::post('/add-to-cart', [CartController::class, 'addtoCart'])->name('store.addtocart')->middleware('auth');



Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'getDashboardData'])->name('dashboard.data');
    Route::resource('brands', BrandController::class);
    Route::resource('addresses', AddressController::class);
    Route::resource('carts', CartController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('coupons', CouponController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('products', ProductController::class);
    Route::resource('product-variants', ProductVariantController::class);
    Route::resource('payment-methods', PaymentMethodController::class);
    Route::resource('transactions', TransactionController::class);
    Route::resource('transaction-logs', TransactionLogController::class);
    Route::resource('users', UserController::class)->names('admin.users');
    Route::resource('carousel-images', CarouselImageController::class);
});



require __DIR__ . '/auth.php';
