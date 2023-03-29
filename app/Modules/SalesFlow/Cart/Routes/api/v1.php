<?php

use Illuminate\Support\Facades\Route;
use App\Modules\SalesFlow\Cart\Http\Controllers\API\CouponController;
use App\Modules\SalesFlow\Cart\Http\Controllers\API\CartController;

Route::prefix('v1/cart')->group(function () {
    Route::get('', [CartController::class, 'list']);
    Route::get('{id}', [CartController::class, 'find']);
});

Route::prefix('v1/coupon')->group(function () {
    Route::get('', [CouponController::class, 'list']);
    Route::get('{id}', [CouponController::class, 'find']);
});
