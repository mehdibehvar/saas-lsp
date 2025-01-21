<?php

use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\CartController;
use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\CartItemController;
use Illuminate\Support\Facades\Route;

//use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\AdditiveController;
//use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\CouponController;

Route::prefix('cart-item')->name('cart-item.')->middleware('auth:api')->group(function () {
    Route::get('/', [CartItemController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CartItemController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CartItemController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('cart')->name('cart.')->middleware('auth:api')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CartController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CartController::class, 'signal'])->name('signal')->middleware('auth:api');
});
//Route::prefix('additive')->name('additive.')->group(function () {
//    Route::get('/', [AdditiveController::class, 'index'])->name('index');
//    Route::get('/{id}/{field?}', [AdditiveController::class, 'show'])->name('show');
//    Route::patch('/{id}', [AdditiveController::class, 'signal'])->name('signal')->middleware('auth:api');
//});
//Route::prefix('coupon')->name('coupon.')->group(function () {
//    Route::get('/', [CouponController::class, 'index'])->name('index');
//    Route::get('/{id}/{field?}', [CouponController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CouponController::class, 'signal'])->name('signal')->middleware('auth:api');
//});
