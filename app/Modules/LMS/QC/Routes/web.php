<?php

use App\Modules\LMS\QC\Http\Controllers\Note\NoteController;
use App\Modules\LMS\QC\Http\Controllers\Review\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/review')->group(function () {
    Route::get('list', [ReviewController::class, 'list'])->name('lms.review.list');
    Route::post('add', [ReviewController::class, 'add'])->name('lms.review.add');
    Route::put('{review:id}/update', [ReviewController::class, 'update'])->name('lms.review.update');
});

Route::prefix('lms/note')->group(function () {
    Route::post('add', [NoteController::class, 'add']);
    Route::delete('{note:id}/remove', [NoteController::class, 'remove']);
});
