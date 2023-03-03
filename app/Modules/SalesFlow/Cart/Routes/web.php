<?php

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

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
    });
