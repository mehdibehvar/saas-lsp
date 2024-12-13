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

use App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\InvoiceController;
use App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\ProformaController;
use Illuminate\Support\Facades\Route;

Route::prefix('proforma')
    ->name('proforma.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('form-data/{mobile}', [ProformaController::class, 'formData'])
            ->name('formData')
        ;

        Route::post('store', [ProformaController::class, 'store'])
            ->name('store')
        ;
    });

Route::prefix('invoice')
    ->name('invoice.')
    ->middleware('auth:api')
    ->group(static function (): void {
        Route::get('index', [InvoiceController::class, 'index'])
            ->name('index')
        ;
    });
