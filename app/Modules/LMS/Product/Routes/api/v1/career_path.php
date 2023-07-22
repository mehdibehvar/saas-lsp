<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Product\Http\Controllers\API\V1\CareerPathController;


Route::prefix('lms/career-path')->middleware('auth:sanctum')->name('api.lms.career-path.')->group(function () {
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
