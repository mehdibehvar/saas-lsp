<?php

use App\Modules\LMS\QC\Http\Controllers\API\V3\Client\NoteController;
use App\Modules\LMS\QC\Http\Controllers\API\V3\Client\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('note')->name('note.')->group(function () {
    Route::get('/', [NoteController::class, 'index'])->name('index');
    Route::get('/{id}', [NoteController::class, 'show'])->name('show');
    Route::patch('/{id}', [NoteController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('review')->name('review.')->group(function () {
    Route::get('/', [ReviewController::class, 'index'])->name('index');
    Route::get('/{id}', [ReviewController::class, 'show'])->name('show');
    Route::patch('/{id}', [ReviewController::class, 'signal'])->name('signal')->middleware('auth:api');
});