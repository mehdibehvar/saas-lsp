<?php

use App\Modules\Shop\Http\Controllers\API\V3\Client\OrderController;
use App\Modules\Shop\Http\Controllers\API\V3\Client\ProductController;
use App\Modules\Shop\Http\Controllers\API\V3\Client\SentCalendarController;
use Illuminate\Support\Facades\Route;

Route::prefix('product')->name('product.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('filter', [ProductController::class, 'filter']);
    Route::get('/{id}', [ProductController::class, 'show'])->name('show');
});

Route::get('sent-calendar', [SentCalendarController::class, 'index'])
    ->middleware('auth:api')
    ->name('sent-calendar.index');

Route::prefix('order')
    ->name('order.')
    ->middleware('auth:api')
    ->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::post('/', [OrderController::class, 'store']);
        Route::get('{id}', [OrderController::class, 'show'])->name('show');
    });
