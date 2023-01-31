<?php

use Illuminate\Support\Facades\Route;
use Modules\LMS\Http\Controllers\API\V1\ProductController;

Route::prefix('v1/lms/product')->name('api.lms.product.')->group(function () {
    Route::post('save', [ProductController::class, 'save'])->name('save');
    Route::get('{product:id}/chapters', [ProductController::class, 'chapters'])->name('chapters');
    Route::post('chapter', [ProductController::class, 'addChapter'])->name('chapter.add');
    Route::get('{product:id}/items', [ProductController::class, 'items'])->name('items');
    Route::post('item', [ProductController::class, 'addItem'])->name('item.add');
    Route::put('order', [ProductController::class, 'updateOrders'])->name('order.update');
});
