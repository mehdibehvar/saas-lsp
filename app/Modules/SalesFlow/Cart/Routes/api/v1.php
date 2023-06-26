<?php

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Http\Controllers\API\CouponController;
use Illuminate\Support\Facades\Route;
use App\Modules\SalesFlow\Cart\Http\Controllers\API\CartController;

Route::prefix('v1/cart')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('screen', [CartController::class, 'screen'])
            ->can('view', Cart::class);

        Route::post('add', [CartController::class, 'addItem'])
            ->can('add', Cart::class);

        Route::delete('delete/{cartItem}', [CartController::class, 'deleteItem'])
            ->can('delete', 'cartItem');

        //Route::get('{id}', [CartController::class, 'find']);
    });

Route::prefix('v1/coupon')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::post('apply/{cart}', [CouponController::class, 'apply']);

        Route::delete('unapply/{cart}/{coupon}', [CouponController::class, 'unapply'])
            ->can('unapply', Coupon::class.',coupon,cart');
    });
