<?php

use App\Core\Comment\Http\Controllers\API\V3\Client\CommentController;
use Illuminate\Support\Facades\Route;

Route::prefix('comment')->name('comment.')->group(function () {
    Route::get('/', [CommentController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CommentController::class, 'show'])->name('show');
    Route::patch('/{id}', [CommentController::class, 'signal'])->name('signal')->middleware('auth:api');
});