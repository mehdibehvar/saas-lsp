<?php

use App\Modules\LMS\Product\Http\Controllers\API\V1\CareerPathController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductItemAttachmentController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductItemController;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductEditorController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/lms/product')->middleware('auth:sanctum')->name('api.lms.product.')->group(function () {
    Route::get('{product:id}/rich', [ProductEditorController::class, 'rich'])->name('editor');
    Route::post('{product:id}/chapter', [ProductEditorController::class, 'addChapter'])->name('chapter.add');
    Route::post('{product:id}/item', [ProductEditorController::class, 'addItem'])->name('item.add');
    Route::put('{product:id}/sort', [ProductEditorController::class, 'sort'])->name('sort');
    Route::post('{product:id}/assessment', [ProductEditorController::class, 'addAssessment'])->name('assessment.add');
    Route::get('{product:id}/search-chapters', [ProductEditorController::class, 'searchThroughTheChapters'])->name('chapter.search');
    Route::post('{product:id}/import-chapter', [ProductEditorController::class, 'importChapter'])->name('chapter.import');
    Route::get('{product:id}/chapter/{id}/stats', [ProductController::class, 'getChapterStats']);
});

Route::prefix('v1/lms/product')->name('api.lms.product.')->group(function () {
    Route::get('stats', [ProductController::class, 'stats']);
    Route::get('{product:id}/faculty', [ProductController::class, 'getFaculty']);
    Route::get('{product:id}/demo', [ProductController::class, 'getDemoVideos']);
    Route::get('{product:id}/chapters', [ProductController::class, 'ch  apters']);
    Route::get('{product:id}/item/{id}/next', [ProductController::class, 'getNextItem']);
    Route::get('{product:id}/item/{id}/prev', [ProductController::class, 'getPrevItem']);
    Route::get('search', [ProductController::class, 'search'])->name('search');
    Route::get('chapter-and-courses', [ProductController::class, 'search'])->name('search');
    Route::post('save', [ProductController::class, 'save'])->name('save');
    Route::get('super-types', [ProductController::class, 'superTypes'])->name('super-types');
    Route::get('param', [ProductController::class, 'param']);
    Route::get('by-highest-student-amount', [ProductController::class, 'byHighestStudentAmount']);
    Route::get('', [ProductController::class, 'list']);
    Route::get('{id}', [ProductController::class, 'find']);
});

Route::prefix('v1/lms/product-item/{productItem:id}')->middleware('auth:sanctum')->name('api.lms.product-item.')->group(function () {
    Route::put('toggle', [ProductItemController::class, 'toggle'])->name('toggle');
    Route::put('schedule', [ProductItemController::class, 'schedule'])->name('schedule');
    Route::delete('delete', [ProductItemController::class, 'delete'])->name('delete');
    Route::put('update', [ProductItemController::class, 'update'])->name('update');
    Route::get('attachments', [ProductItemAttachmentController::class, 'list'])->name('attachments');
    Route::post('attachments', [ProductItemAttachmentController::class, 'createOrUpdate'])->name('attachments.create-or-update');
    Route::delete('attachments', [ProductItemAttachmentController::class, 'delete'])->name('attachments.delete');
});

Route::prefix('v1/lms/career-path')->middleware('auth:sanctum')->name('api.lms.career-path.')->group(function () {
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
