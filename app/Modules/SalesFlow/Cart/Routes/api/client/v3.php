<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\CartController;
use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\CartItemController;
use Illuminate\Support\Facades\Route;

// use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\AdditiveController;
// use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client\CouponController;

Route::prefix('cart-item')->name('cart-item.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [CartItemController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CartItemController::class, 'show'])->name('show');
    //    Route::patch('/{id}', [CartItemController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('cart')->name('cart.')->group(static function (): void {
    Route::get('/', [CartController::class, 'index'])
        ->middleware('auth:api')
        ->name('index')
    ;
    Route::get('/{id}/{field?}', [CartController::class, 'show'])->name('show');
    //    Route::patch('/{id}', [CartController::class, 'signal'])->name('signal')->middleware('auth:api');
});
// Route::prefix('additive')->name('additive.')->group(function () {
//    Route::get('/', [AdditiveController::class, 'index'])->name('index');
//    Route::get('/{id}/{field?}', [AdditiveController::class, 'show'])->name('show');
//    Route::patch('/{id}', [AdditiveController::class, 'signal'])->name('signal')->middleware('auth:api');
// });
// Route::prefix('coupon')->name('coupon.')->group(function () {
//    Route::get('/', [CouponController::class, 'index'])->name('index');
//    Route::get('/{id}/{field?}', [CouponController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CouponController::class, 'signal'])->name('signal')->middleware('auth:api');
// });
