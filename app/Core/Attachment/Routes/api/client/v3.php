<?php

use App\Core\Attachment\Http\Controllers\API\V3\Client\AttachmentController;
use App\Core\Attachment\Http\Controllers\API\V3\Client\HasAttachmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('attachment')->name('attachment.')->group(function () {
    Route::get('/', [AttachmentController::class, 'index'])->name('index');
    Route::get('/{id}', [AttachmentController::class, 'show'])->name('show');
    Route::patch('/{id}', [AttachmentController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('has-attachment')->name('has-attachment.')->group(function () {
    Route::get('/', [HasAttachmentController::class, 'index'])->name('index');
    Route::get('/{id}', [HasAttachmentController::class, 'show'])->name('show');
    Route::patch('/{id}', [HasAttachmentController::class, 'signal'])->name('signal')->middleware('auth:api');
});