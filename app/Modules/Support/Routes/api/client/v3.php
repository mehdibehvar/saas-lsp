<?php

use App\Modules\Support\Http\Controllers\API\V3\Client\TopicController;
use App\Modules\Support\Http\Controllers\API\V3\Client\CommunityController;
use App\Modules\Support\Http\Controllers\API\V3\Client\ReplyController;
use Illuminate\Support\Facades\Route;

Route::prefix('topic')->name('topic.')->group(function () {
    Route::get('/', [TopicController::class, 'index'])->name('index');
    Route::get('/{id}', [TopicController::class, 'show'])->name('show');
    Route::patch('/{id}', [TopicController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('community')->name('community.')->group(function () {
    Route::get('/', [CommunityController::class, 'index'])->name('index');
    Route::get('/{id}', [CommunityController::class, 'show'])->name('show');
    Route::patch('/{id}', [CommunityController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('reply')->name('reply.')->group(function () {
    Route::get('/', [ReplyController::class, 'index'])->name('index');
    Route::get('/{id}', [ReplyController::class, 'show'])->name('show');
    Route::patch('/{id}', [ReplyController::class, 'signal'])->name('signal')->middleware('auth:api');
});