<?php

use App\Modules\LMS\Product\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Product\Http\Controllers\CareerPathController;

Route::prefix('lms/product')->name('lms.product.')->group(function () {
    Route::get('list', [ProductController::class, 'list'])->name('list');
    Route::get('add', [ProductController::class, 'addOrEdit'])->name('add');
    Route::get('{product:id}/edit', [ProductController::class, 'addOrEdit'])->name('edit');
    Route::get('search', [ProductController::class,'search'])->name('search');
    Route::get('{slug}/editor', [ProductController::class, 'productItemsEditor'])->name('editor');
    Route::view('{id}/payment_plans', 'modules.lms.product.product-payment-plans')->name('payment.plans');
    Route::get('{product:id}/catalogue-and-banner', [ProductController::class, 'uploadCatalogueAndBannerForm'])->name('catalogue-and-banner.form');
    Route::get('{product:id}/catalogue-and-banner-sidebar', [ProductController::class, 'uploadCatalogueAndBannerFormSidebar'])->name('catalogue-and-banner-sidebar.form');
    Route::post('{product:id}/import-items', [ProductController::class, 'importItems'])->name('import-items');
    Route::put('{product:id}/catalogue', [ProductController::class, 'uploadCatalogue'])->name('catalogue.upload');
    Route::put('{product:id}/banner', [ProductController::class, 'uploadBanner'])->name('banner.upload');
    Route::put('{product:id}/intro-video', [ProductController::class, 'uploadIntroVideo'])->name('intro-video.upload');
    Route::put('{product:id}/color', [ProductController::class, 'setColor'])->name('set-color.upload');
    Route::put('{product:id}/metadata', [ProductController::class, 'metadata'])->name('metadata');
    Route::post('{product:id}/delete', [ProductController::class, 'delete'])->name('delete');
    Route::post('{product:id}/upload-to-stream-service', [ProductController::class, 'uploadToStreamService'])->name('upload-to-stream-service');
});


Route::prefix('lms/career-path')->name('lms.career-path.')->group(function () {
    Route::get('list', [CareerPathController::class, 'index'])->name('list');
    Route::get('add', [CareerPathController::class, 'add'])->name('add');
    Route::get('{careerPath:id}/edit', [CareerPathController::class, 'edit'])->name('edit');
});
