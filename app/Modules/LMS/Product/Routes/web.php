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

use App\Modules\LMS\Product\Http\Controllers\CareerPathController;
use App\Modules\LMS\Product\Http\Controllers\ProductController;
use App\Modules\LMS\Product\Http\Controllers\ProductOpusController;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/product')->name('lms.product.')->group(static function (): void {
    Route::get('list', [ProductController::class, 'list'])
        ->name('list')
    ;

    Route::get('add', [ProductController::class, 'addOrEdit'])
        ->name('add')
    ;

    Route::get('{product:id}/edit', [ProductController::class, 'addOrEdit'])
        ->name('edit')
    ;

    Route::get('search', [ProductController::class, 'search'])
        ->name('search')
    ;

    Route::get('{slug}/editor', [ProductController::class, 'productItemsEditor'])
        ->name('editor')
    ;

    Route::view('{id}/payment_plans', 'modules.lms.product.product-payment-plans')
        ->name('payment.plans')
    ;

    Route::get('{product:id}/catalogue-and-banner', [ProductController::class, 'uploadCatalogueAndBannerForm'])
        ->name('catalogue-and-banner.form')
    ;

    Route::post('{product:id}/import-items', [ProductController::class, 'importItems'])
        ->name('import-items')
    ;

    Route::put('{product:id}/catalogue', [ProductController::class, 'uploadCatalogue'])
        ->name('catalogue.upload')
    ;

    Route::put('{product:id}/banner', [ProductController::class, 'uploadBanner'])
        ->name('banner.upload')
    ;

    Route::put('{product:id}/intro-video', [ProductController::class, 'uploadIntroVideo'])
        ->name('intro-video.upload')
    ;

    Route::put('{product:id}/color', [ProductController::class, 'setColor'])
        ->name('set-color.upload')
    ;

    Route::put('{product:id}/metadata', [ProductController::class, 'metadata'])
        ->name('metadata')
    ;

    Route::put('{product:id}/quick-pay', [ProductController::class, 'quickPay'])
        ->name('quick-pay')
    ;

    Route::post('{product:id}/delete', [ProductController::class, 'delete'])
        ->name('delete')
    ;

    Route::post('{product:id}/upload-to-stream-service', [ProductController::class, 'uploadToStreamService'])
        ->name('upload-to-stream-service')
    ;

    Route::get('get-for-select', [ProductController::class, 'getForSelect'])
        ->name('getForSelect')
    ;
});

Route::prefix('lms/career-path')->name('lms.career-path.')->group(static function (): void {
    Route::get('list', [CareerPathController::class, 'index'])->name('list');
    Route::get('add', [CareerPathController::class, 'add'])->name('add');
    Route::get('{careerPath:id}/edit', [CareerPathController::class, 'edit'])->name('edit');
});

Route::prefix('lms/opus')->name('lms.opus.')->group(static function (): void {
    Route::get('list', [ProductOpusController::class, 'list'])->name('list');
    Route::put('{opus:id}/toggle-featured', [ProductOpusController::class, 'toggleFeatured'])->name('toggle-featured');
});
