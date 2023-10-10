<?php

use App\Modules\Shop\Http\Controllers\API\SentCalendarController;
use Illuminate\Support\Facades\Route;
use App\Modules\Shop\Http\Controllers\API\ProductController;

Route::prefix('shop/product')->group(function () {
    Route::get('list', [ProductController::class, 'list']);
    Route::get('{id}', [ProductController::class, 'find']);
});

Route::prefix('shop/sent-calendar')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('list', [SentCalendarController::class, 'list']);
    });
