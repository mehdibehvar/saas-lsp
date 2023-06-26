<?php

use App\Modules\SalesFlow\Cart\Entities\Cart;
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

/*Route::prefix('v1/coupon')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('', [CouponController::class, 'list']);
        Route::get('{id}', [CouponController::class, 'find']);
    });*/
