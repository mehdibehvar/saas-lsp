<?php

use App\Modules\LMS\QC\Http\Controllers\API\V3\Admin\NoteController;
use App\Modules\LMS\QC\Http\Controllers\API\V3\Admin\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('note')->name('note.')->middleware('auth:api')->group(function () {
    Route::get('/', [NoteController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [NoteController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [NoteController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [NoteController::class, 'signal'])->name('signal');
    Route::post('/', [NoteController::class, 'store'])->name('store');
    Route::put('/{id}', [NoteController::class, 'update'])->name('update');
    Route::delete('/{id}', [NoteController::class, 'delete'])->name('delete');
});
Route::prefix('review')->name('review.')->middleware('auth:api')->group(function () {
    Route::get('/', [ReviewController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ReviewController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [ReviewController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ReviewController::class, 'signal'])->name('signal');
    Route::post('/', [ReviewController::class, 'store'])->name('store');
    Route::put('/{id}', [ReviewController::class, 'update'])->name('update');
    Route::delete('/{id}', [ReviewController::class, 'delete'])->name('delete');
});