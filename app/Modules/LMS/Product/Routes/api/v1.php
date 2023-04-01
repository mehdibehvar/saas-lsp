<?php

use App\Modules\LMS\Product\Http\Controllers\API\V1\CareerPathController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductItemAttachmentController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductEditorController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/lms/product')->name('api.lms.product.')->group(function () {
    Route::get('{product:id}/editor', [ProductEditorController::class, 'editor'])->name('editor');
    Route::get('search', [ProductController::class, 'search'])->name('search');
    Route::post('save', [ProductController::class, 'save'])->name('save');
    Route::get('{product:id}/chapters', [ProductController::class, 'chapters'])->name('chapters');
    Route::post('{product:id}/chapter', [ProductController::class, 'addChapter'])->name('chapter.add');
    Route::get('{product:id}/items', [ProductController::class, 'items'])->name('items');
    Route::post('{product:id}/item', [ProductController::class, 'addItem'])->name('item.add');
    Route::put('{product:id}/sort', [ProductController::class, 'sort'])->name('sort');
    Route::get('{product:id}/stats', [ProductController::class, 'stats'])->name('stats');
    Route::get('super-types', [ProductController::class, 'superTypes'])->name('super-types');
    Route::get('', [ProductController::class, 'list']);
    Route::get('{id}', [ProductController::class, 'find']);
});

Route::prefix('v1/lms/product-item/{productItem:id}')->name('api.lms.product-item.')->group(function () {
    Route::put('toggle', [ProductItemController::class, 'toggle'])->name('toggle');
    Route::put('schedule', [ProductItemController::class, 'schedule'])->name('schedule');
    Route::delete('delete', [ProductItemController::class, 'delete'])->name('delete');
    Route::put('update', [ProductItemController::class, 'update'])->name('update');
    Route::get('attachments', [ProductItemAttachmentController::class, 'list'])->name('attachments');
    Route::post('attachments', [ProductItemAttachmentController::class, 'create'])->name('attachments.add');
    Route::put('attachments', [ProductItemAttachmentController::class, 'update'])->name('attachments.update');
    Route::delete('attachments', [ProductItemAttachmentController::class, 'delete'])->name('attachments.delete');
});

Route::prefix('v1/lms/career-path')->name('api.lms.career-path')->group(function () {
    Route::get('', [CareerPathController::class, 'list'])->name('list');
    Route::get('{id}', [CareerPathController::class, 'show'])->name('show');
    Route::get('{careerPath:id}/items', [CareerPathController::class, 'showItems'])->name('show-items');
    Route::post('save-info', [CareerPathController::class, 'saveInfo'])->name('save-info');
    Route::post('{careerPath:id}/add-item', [CareerPathController::class, 'addItem'])->name('add-item');
    Route::delete('{careerPath:id}/remove-item', [CareerPathController::class, 'removeItem'])->name('remove-product');
    Route::put('{careerPath:id}/reorder', [CareerPathController::class, 'reOrder'])->name('reorder');
    Route::post('{careerPath:id}/add-attachment', [CareerPathController::class, 'addOrUpdateAttachment'])->name('add-or-update-attachment');
    Route::delete('{careerPath:id}/attachment/{id}/remove', [CareerPathController::class, 'removeAttachment'])->name('remove-attachment');
});
