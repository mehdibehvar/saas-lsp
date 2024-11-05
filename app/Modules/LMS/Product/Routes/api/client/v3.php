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

use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\LMSController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\ProductController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\ProductItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\ProductOpusController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Client\ProductTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('stat')->name('stat.')->group(static function (): void {
    Route::get('/', [LMSController::class, 'stat'])->name('stat');
});
Route::prefix('product-type')->name('product-type.')->group(static function (): void {
    Route::get('/', [ProductTypeController::class, 'index'])->name('index');
});
Route::prefix('product')->name('product.')->group(static function (): void {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/simple', [ProductController::class, 'simpleIndex'])->name('index');
    Route::get('/{slug}', [ProductController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [ProductController::class, 'keyValList'])->name('keyValList');
});
Route::prefix('product-item')->name('product-item.')->group(static function (): void {
    Route::get('/', [ProductItemController::class, 'index'])->name('index');
    Route::get('/simple', [ProductItemController::class, 'simpleIndex'])->name('index');
    Route::get('/{id}', [ProductItemController::class, 'show'])->name('show');
    Route::get('/{id}/navigate', [ProductItemController::class, 'navigate'])->name('navigate')->middleware('auth:api');
    Route::get('/{id}/{field?}', [ProductItemController::class, 'show'])->name('show');
});

Route::prefix('opus')->name('opus.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [ProductOpusController::class, 'index'])->name('index');
    Route::post('/', [ProductOpusController::class, 'store'])->name('store');
    Route::put('/{id}', [ProductOpusController::class, 'update'])->name('update');
});
