<?php

use App\Modules\Shop\Http\Controllers\API\OrderController;
use App\Modules\Shop\Http\Controllers\API\SentCalendarController;
use Illuminate\Support\Facades\Route;
use App\Modules\Shop\Http\Controllers\API\ProductController;

Route::prefix('shop/product')->group(function () {
    Route::get('list', [ProductController::class, 'list']);
    Route::get('filter', [ProductController::class, 'filter']);
    Route::get('{id}', [ProductController::class, 'find']);
});

Route::prefix('shop/sent-calendar')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('list', [SentCalendarController::class, 'list']);
    });

Route::prefix('shop/order')
    ->middleware('auth:sanctum')
    ->group(callback: function () {
        Route::get('list', [OrderController::class, 'list']);
        Route::post('create', [OrderController::class, 'create']);
        Route::get('{id}', [OrderController::class, 'find']);
    });
