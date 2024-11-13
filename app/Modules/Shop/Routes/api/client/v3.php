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

use App\Modules\Shop\Http\Controllers\API\V3\Client\OrderController;
use App\Modules\Shop\Http\Controllers\API\V3\Client\ProductController;
use App\Modules\Shop\Http\Controllers\API\V3\Client\SentCalendarController;
use Illuminate\Support\Facades\Route;

Route::prefix('product')->name('product.')->group(static function (): void {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('filter', [ProductController::class, 'filter']);
    Route::get('/{id}/{field?}', [ProductController::class, 'show'])->name('show');
});

Route::get('sent-calendar', [SentCalendarController::class, 'index'])
    ->middleware('auth:api')
    ->name('sent-calendar.index')
;

Route::prefix('order')
    ->name('order.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::post('/', [OrderController::class, 'store']);
        Route::get('{id}/{field?}', [OrderController::class, 'show'])->name('show');
    });
