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

use App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController;
use Illuminate\Support\Facades\Route;

Route::prefix('cart')
    ->name('cart.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('index', [CartController::class, 'index'])
            ->name('index')
        ;

        Route::get('suggested-items/{mobile}', [CartController::class, 'suggestedItems'])
            ->name('suggested-items')
        ;

        Route::post('/', [CartController::class, 'store'])
            ->name('store')
        ;

        Route::put('/{id}', [CartController::class, 'update'])
            ->name('update')
        ;
    });
