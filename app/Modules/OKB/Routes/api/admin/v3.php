<?php

use App\Modules\OKB\Http\Controllers\API\V3\Admin\OKBReplyController;
use App\Modules\OKB\Http\Controllers\API\V3\Admin\OKBTopicController;
use Illuminate\Support\Facades\Route;

//Route::prefix('o-k-b-reply')->name('o-k-b-reply.')->middleware('auth:api')->group(function () {
//    Route::get('/', [OKBReplyController::class, 'index'])->name('index');
//    Route::get('/{id}', [OKBReplyController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [OKBReplyController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [OKBReplyController::class, 'signal'])->name('signal');
//    Route::post('/', [OKBReplyController::class, 'store'])->name('store');
//    Route::put('/{id}', [OKBReplyController::class, 'update'])->name('update');
//    Route::delete('/{id}', [OKBReplyController::class, 'delete'])->name('delete');
//});
//Route::prefix('o-k-b-topic')->name('o-k-b-topic.')->middleware('auth:api')->group(function () {
//    Route::get('/', [OKBTopicController::class, 'index'])->name('index');
//    Route::get('/{id}', [OKBTopicController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [OKBTopicController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [OKBTopicController::class, 'signal'])->name('signal');
//    Route::post('/', [OKBTopicController::class, 'store'])->name('store');
//    Route::put('/{id}', [OKBTopicController::class, 'update'])->name('update');
//    Route::delete('/{id}', [OKBTopicController::class, 'delete'])->name('delete');
//});