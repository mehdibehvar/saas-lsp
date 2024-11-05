<?php

use App\Core\Bookmark\Http\Controllers\API\V3\Client\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::prefix('bookmark')->name('bookmark.')->group(function () {
    Route::get('/', [BookmarkController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BookmarkController::class, 'show'])->name('show');
    Route::patch('/{id}', [BookmarkController::class, 'signal'])->name('signal')->middleware('auth:api');
});