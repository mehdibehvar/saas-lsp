<?php

use App\Core\Comment\Http\Controllers\API\V3\Admin\CommentController;
use Illuminate\Support\Facades\Route;

//Route::prefix('comment')->name('comment.')->middleware('auth:api')->group(function () {
//    Route::get('/', [CommentController::class, 'index'])->name('index');
//    Route::get('/key-val-list/{field}', [CommentController::class, 'keyValList'])->name('keyValList');
//    Route::get('/{id}/{field?}', [CommentController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CommentController::class, 'signal'])->name('signal');
//    Route::post('/', [CommentController::class, 'store'])->name('store');
//    Route::put('/{id}', [CommentController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CommentController::class, 'delete'])->name('delete');
//});
