<?php

declare(strict_types=1);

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

use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\CertificationController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\CertificationTemplateController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\ProductController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\ProductItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\ProductOpusController;
use Illuminate\Support\Facades\Route;

Route::prefix('product')->name('product.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ProductController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ProductController::class, 'show'])->name('show');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::put('/{id}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductController::class, 'delete'])->name('delete');
});
Route::prefix('product-item')->name('product-item.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [ProductItemController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ProductItemController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ProductItemController::class, 'show'])->name('show');
    Route::post('/', [ProductItemController::class, 'store'])->name('store');
    Route::put('/sort', [ProductItemController::class, 'sort'])->name('sort');
    Route::put('/import-chapter', [ProductItemController::class, 'importChapter'])->name('importChapter');
    Route::put('/{id}', [ProductItemController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductItemController::class, 'delete'])->name('delete');
});

Route::prefix('opus')->name('opus.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [ProductOpusController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ProductOpusController::class, 'show'])->name('show');
    Route::put('/{id}', [ProductOpusController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductOpusController::class, 'delete'])->name('delete');
    Route::patch('{id}/toggle-featured', [ProductOpusController::class, 'toggleFeatured'])->name('toggle-featured');
});

Route::prefix('certification-template')->name('certification-template.')->middleware('auth:api')->group(static function (): void {
    Route::post('/', [CertificationTemplateController::class, 'store'])->name('store');
    Route::put('/{id}', [CertificationTemplateController::class, 'update'])->name('update');
});

Route::prefix('certification')->name('certification.')->middleware('auth:api')->group(function () {
    Route::get('/', [CertificationController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [CertificationController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [CertificationController::class, 'show'])->name('show');
    Route::patch('/{id}', [CertificationController::class, 'signal'])->name('signal');
    Route::post('/', [CertificationController::class, 'store'])->name('store');
    Route::put('/{id}', [CertificationController::class, 'update'])->name('update');
    Route::delete('/{id}', [CertificationController::class, 'delete'])->name('delete');
});
