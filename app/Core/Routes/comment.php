<?php

use Illuminate\Support\Facades\Route;


Route::prefix('app/core/comment')->name('core.comment.')->group(function () {
    Route::get('list', [\Core\Comment\Http\Controllers\CommentController::class, 'list'])->name('list');
});
