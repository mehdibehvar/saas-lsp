<?php

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Http\Controllers\CartController;
use App\Modules\SalesFlow\Cart\Http\Controllers\CouponController;
use Illuminate\Support\Facades\Route;

// Orders
Route::prefix('app/salesflow/cart')
    ->middleware('auth')
    ->name('salesflow.cart.')
    ->group(function () {
        Route::get('list', [CartController::class, 'list'])
            ->can('viewAny', Cart::class)
            ->name('list');

        Route::post('{cart}/delete', [CartController::class, 'delete'])
            ->can('delete', 'cart')
            ->name('delete');

        // For Test :
        Route::post('add', [CartController::class, 'createOrUpdate'])
            ->name('store');

        Route::post('add/item/{cart}', [CartController::class, 'addItem'])
            ->name('addItem');
    });


// Coupon
Route::prefix('app/salesflow/coupon')
    ->middleware('auth')
    ->name('salesflow.coupon.')
    ->group(function () {
        Route::get('list', [CouponController::class, 'list'])
            ->can('viewAny', Coupon::class)
            ->name('list');

        Route::get('add', [CouponController::class, 'add'])
            ->can('create', Coupon::class)
            ->name('add');

        Route::post('add', [CouponController::class, 'createOrUpdate'])
            ->can('create', Coupon::class)
            ->name('store');

        Route::post('{coupon}/edit', [CouponController::class, 'createOrUpdate'])
            ->can('update', 'coupon')
            ->name('update');

        Route::post('{coupon}/delete', [CouponController::class, 'delete'])
            ->can('delete', 'coupon')
            ->name('delete');
    });
