<?php

use Illuminate\Support\Facades\Route;
use Modules\LMS\Http\Controllers\API\V1\ProductController;

Route::prefix('v1/lms/product')->name('api.lms.product.')->group(function () {
    Route::post('save', [ProductController::class, 'save'])->name('save');
    Route::get('{id}/chapters', [ProductController::class, 'chapters'])->name('chapters');
    Route::get('{id}/items', [ProductController::class, 'items'])->name('items');
});
