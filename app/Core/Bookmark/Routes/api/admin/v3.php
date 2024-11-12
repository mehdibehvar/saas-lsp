<?php

use App\Core\Bookmark\Http\Controllers\API\V3\Admin\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::prefix('bookmark')->name('bookmark.')->middleware('auth:api')->group(function () {
    Route::get('/', [BookmarkController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BookmarkController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [BookmarkController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [BookmarkController::class, 'signal'])->name('signal');
    Route::post('/', [BookmarkController::class, 'store'])->name('store');
    Route::put('/{id}', [BookmarkController::class, 'update'])->name('update');
    Route::delete('/{id}', [BookmarkController::class, 'delete'])->name('delete');
});