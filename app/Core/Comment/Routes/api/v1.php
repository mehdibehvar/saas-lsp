<?php

use Illuminate\Support\Facades\Route;
use App\Core\Comment\Http\Controllers\API\CommentController;

Route::prefix('comment')
    ->name('api.comment')
    ->group(function () {
    Route::get('', [CommentController::class, 'list']);
    Route::get('{id}', [CommentController::class, 'find']);
    Route::post('', [CommentController::class, 'create'])
        ->name('store');
});
