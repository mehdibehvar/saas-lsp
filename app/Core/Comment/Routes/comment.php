<?php

use App\Core\Comment\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;


Route::prefix('app/core/comment')->middleware('auth')->name('core.comment.')->group(function () {
    Route::get('list', [CommentController::class, 'list'])->name('list');

    Route::post('create', [CommentController::class, 'create'])->name('create');
    Route::post('{comment}/partialUpdate', [CommentController::class, 'partialUpdate'])->name('partial.update');

    Route::post('{comment}/delete', [CommentController::class, 'delete'])->name('delete');
});
