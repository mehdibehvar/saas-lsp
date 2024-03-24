<?php

use App\Modules\Support\Http\Controllers\API\V3\Admin\TopicController;
use App\Modules\Support\Http\Controllers\API\V3\Admin\CommunityController;
use App\Modules\Support\Http\Controllers\API\V3\Admin\ReplyController;
use Illuminate\Support\Facades\Route;

//Route::prefix('topic')->name('topic.')->middleware('auth:api')->group(function () {
//    Route::get('/', [TopicController::class, 'index'])->name('index');
//    Route::get('/{id}', [TopicController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [TopicController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [TopicController::class, 'signal'])->name('signal');
//    Route::post('/', [TopicController::class, 'store'])->name('store');
//    Route::put('/{id}', [TopicController::class, 'update'])->name('update');
//    Route::delete('/{id}', [TopicController::class, 'delete'])->name('delete');
//});
//Route::prefix('community')->name('community.')->middleware('auth:api')->group(function () {
//    Route::get('/', [CommunityController::class, 'index'])->name('index');
//    Route::get('/{id}', [CommunityController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [CommunityController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [CommunityController::class, 'signal'])->name('signal');
//    Route::post('/', [CommunityController::class, 'store'])->name('store');
//    Route::put('/{id}', [CommunityController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CommunityController::class, 'delete'])->name('delete');
//});
//Route::prefix('reply')->name('reply.')->middleware('auth:api')->group(function () {
//    Route::get('/', [ReplyController::class, 'index'])->name('index');
//    Route::get('/{id}', [ReplyController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [ReplyController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [ReplyController::class, 'signal'])->name('signal');
//    Route::post('/', [ReplyController::class, 'store'])->name('store');
//    Route::put('/{id}', [ReplyController::class, 'update'])->name('update');
//    Route::delete('/{id}', [ReplyController::class, 'delete'])->name('delete');
//});