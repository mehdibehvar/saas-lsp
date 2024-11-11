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

use App\Core\Brand\Http\Controllers\API\V3\Admin\BrandContactInfoController;
use App\Core\Brand\Http\Controllers\API\V3\Admin\BrandController;
use Illuminate\Support\Facades\Route;

Route::prefix('brand')->name('brand.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BrandController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [BrandController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [BrandController::class, 'signal'])->name('signal');
    Route::post('/', [BrandController::class, 'store'])->name('store');
    Route::put('/{id}', [BrandController::class, 'update'])->name('update');
    Route::delete('/{id}', [BrandController::class, 'delete'])->name('delete');
    Route::patch('{id}/toggle-main', [BrandController::class, 'toggleMain'])->name('toggle-main');
});
Route::prefix('brand-contact-info')->name('brand-contact-info.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [BrandContactInfoController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BrandContactInfoController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [BrandContactInfoController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [BrandContactInfoController::class, 'signal'])->name('signal');
    Route::post('/', [BrandContactInfoController::class, 'store'])->name('store');
    Route::put('/{id}', [BrandContactInfoController::class, 'update'])->name('update');
    Route::delete('/{id}', [BrandContactInfoController::class, 'delete'])->name('delete');
});
