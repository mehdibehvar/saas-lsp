<?php

use Illuminate\Support\Facades\Route;
use Modules\LMS\Http\Controllers\API\V1\ProductController;
use Modules\LMS\Http\Controllers\API\V1\ProductItemController;
use Modules\LMS\Http\Controllers\API\V1\ProductItemAttachmentController;

Route::prefix('v1/lms/product')->name('api.lms.product.')->group(function () {
    Route::post('save', [ProductController::class, 'save'])->name('save');
    Route::get('{product:id}/chapters', [ProductController::class, 'chapters'])->name('chapters');
    Route::post('{product:id}/chapter', [ProductController::class, 'addChapter'])->name('chapter.add');
    Route::get('{product:id}/items', [ProductController::class, 'items'])->name('items');
    Route::post('item', [ProductController::class, 'addItem'])->name('item.add');
    Route::put('order', [ProductController::class, 'updateOrders'])->name('order.update');
    Route::get('{product:id}/stats', [ProductController::class, 'stats'])->name('stats');
    Route::get('{product:id}/sort', [ProductController::class, 'sort'])->name('sort');
});

Route::prefix('v1/lms/product-item')->name('api.lms.product-item.')->group(function () {
    Route::delete('{productItem:id}', [ProductItemController::class, 'delete'])->name('delete');
    Route::put('{productItem:id}', [ProductItemController::class, 'update'])->name('update');
    Route::get('{productItem:id}/attachments', [ProductItemAttachmentController::class, 'list'])->name('attachments');
    Route::post('{productItem:id}/attachments', [ProductItemAttachmentController::class, 'create'])->name('attachments.add');
    Route::put('{productItem:id}/attachments', [ProductItemAttachmentController::class, 'update'])->name('attachments.update');
    Route::delete('{productItem:id}/attachments', [ProductItemAttachmentController::class, 'delete'])->name('attachments.delete');
});
