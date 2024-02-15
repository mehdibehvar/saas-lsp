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

use App\Core\Brand\Http\Controllers\API\V3\Client\BrandController;
use App\Core\Brand\Http\Controllers\API\V3\Client\BrandContactInfoController;
use Illuminate\Support\Facades\Route;

Route::prefix('brand')->name('brand.')->group(static function (): void {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('/{id}', [BrandController::class, 'show'])->name('show');
    Route::post('', [BrandController::class, 'store'])->name('store');
    Route::put('{id}', [BrandController::class, 'update'])->name('update');
    Route::delete('{id}', [BrandController::class, 'delete'])->name('delete');
    Route::patch('/{id}', [BrandController::class, 'signal'])->name('signal')->middleware('auth:api');
});

Route::prefix('brand-contact-info')->name('brand-contact-info.')->group(function () {
    Route::get('/', [BrandContactInfoController::class, 'index'])->name('index');
    Route::get('/types', [BrandContactInfoController::class, 'types'])->name('types');
    Route::get('/{id}', [BrandContactInfoController::class, 'show'])->name('show');
    Route::patch('/{id}', [BrandContactInfoController::class, 'signal'])->name('signal')->middleware('auth:api');
});
