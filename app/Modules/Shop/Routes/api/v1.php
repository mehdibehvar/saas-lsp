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

use App\Modules\Shop\Http\Controllers\API\OrderController;
use App\Modules\Shop\Http\Controllers\API\ProductController;
use App\Modules\Shop\Http\Controllers\API\SentCalendarController;
use Illuminate\Support\Facades\Route;

Route::prefix('shop/product')->group(static function (): void {
    Route::get('list', [ProductController::class, 'list']);
    Route::get('filter', [ProductController::class, 'filter']);
    Route::get('{id}', [ProductController::class, 'find']);
});

Route::prefix('shop/sent-calendar')
    ->middleware('auth:sanctum')
    ->group(static function (): void {
        Route::get('list', [SentCalendarController::class, 'list']);
    })
;

Route::prefix('shop/order')
    ->middleware('auth:sanctum')
    ->group(callback: static function (): void {
        Route::get('list', [OrderController::class, 'list']);
        Route::post('create', [OrderController::class, 'create']);
        Route::get('{id}', [OrderController::class, 'find']);
    });
