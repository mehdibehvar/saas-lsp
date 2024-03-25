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

use App\Modules\Shop\Http\Controllers\OrderController;
use App\Modules\Shop\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('shop/order')->as('shop.order.')->group(static function (): void {
    Route::get('list', [OrderController::class, 'list'])->name('list');
    Route::get('{order}', [OrderController::class, 'show'])->name('show');
    Route::post('{order}/tracking-code', [OrderController::class, 'updateTrackingCode'])->name('tracking-code');
    Route::post('{order}/log', [OrderController::class, 'storeLog'])->name('store-log');
    Route::post('{order}', [OrderController::class, 'update'])->name('update');
});

Route::prefix('shop/product')->as('shop.product.')->group(static function (): void {
    Route::get('list', [ProductController::class, 'list'])->name('list');
    Route::get('add', [ProductController::class, 'add'])->name('add');
    Route::post('save', [ProductController::class, 'save'])->name('save');
    Route::get('{product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::post('{product}/delete', [ProductController::class, 'delete'])->name('delete');
    Route::post('images', [ProductController::class, 'images'])->name('images');
    Route::get('get-for-select', [ProductController::class, 'getForSelect'])->name('getForSelect');
});
