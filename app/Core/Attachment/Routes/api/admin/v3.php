<?php

use App\Core\Attachment\Http\Controllers\API\V3\Admin\AttachmentController;
use App\Core\Attachment\Http\Controllers\API\V3\Admin\HasAttachmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('attachment')->name('attachment.')->middleware('auth:api')->group(function () {
    Route::get('/', [AttachmentController::class, 'index'])->name('index');
    Route::get('/{id}', [AttachmentController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [AttachmentController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AttachmentController::class, 'signal'])->name('signal');
    Route::post('/', [AttachmentController::class, 'store'])->name('store');
    Route::put('/{id}', [AttachmentController::class, 'update'])->name('update');
    Route::delete('/{id}', [AttachmentController::class, 'delete'])->name('delete');
});
Route::prefix('has-attachment')->name('has-attachment.')->middleware('auth:api')->group(function () {
    Route::get('/', [HasAttachmentController::class, 'index'])->name('index');
    Route::get('/{id}', [HasAttachmentController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [HasAttachmentController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [HasAttachmentController::class, 'signal'])->name('signal');
    Route::post('/', [HasAttachmentController::class, 'store'])->name('store');
    Route::put('/{id}', [HasAttachmentController::class, 'update'])->name('update');
    Route::delete('/{id}', [HasAttachmentController::class, 'delete'])->name('delete');
});