<?php

use App\Modules\LMS\Product\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Product\Http\Controllers\CareerPathController;

Route::prefix('lms/product')->name('lms.product.')->group(function () {
    Route::get('list', [ProductController::class, 'list'])->name('list');
    Route::get('add', [ProductController::class, 'addOrEdit'])->name('add');
    Route::get('{product:id}/edit', [ProductController::class, 'addOrEdit'])->name('edit');
    Route::get('{slug}/editor', [ProductController::class, 'productItemsEditor'])->middleware('auth.sanctum.login')->name('editor');
    Route::get('{id}/payment_plans', function () {
        return view('modules.lms.product.product-payment-plans');
    })->name('payment.plans');
    Route::get('{product:id}/catalogue-and-banner', [ProductController::class, 'uploadCatalogueAndBannerForm'])->name('catalogue-and-banner.form');
    Route::put('{product:id}/catalogue', [ProductController::class, 'uploadCatalogue'])->name('catalogue.upload');
    Route::put('{product:id}/banner', [ProductController::class, 'uploadBanner'])->name('banner.upload');
});


Route::prefix('lms/career-path')->name('lms.career-path.')->group(function () {
    Route::get('list', [CareerPathController::class, 'index'])->name('list');
    Route::get('add', [CareerPathController::class, 'add'])->name('add');
    Route::get('{careerPath:id}/edit', [CareerPathController::class, 'edit'])->name('edit');
});

Route::get('upload-product-item-attachment', function () {
    $product = \App\Modules\LMS\Product\Entities\Product::first();

    return view('sample.upload-product-item-attachment', compact('product'));
});

Route::get('upload-career-path-attachment', function () {
    $careerPath = \App\Modules\LMS\Product\Entities\CareerPath::first();

    return view('sample.upload-career-path-attachment', compact('careerPath'));
});
