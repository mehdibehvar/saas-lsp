<?php

use App\Modules\OKB\Http\Controllers\API\V3\Client\OKBReplyController;
use App\Modules\OKB\Http\Controllers\API\V3\Client\OKBTopicController;
use Illuminate\Support\Facades\Route;

Route::prefix('o-k-b-reply')->name('o-k-b-reply.')->group(function () {
    Route::get('/', [OKBReplyController::class, 'index'])->name('index');
    Route::get('/{id}', [OKBReplyController::class, 'show'])->name('show');
    Route::patch('/{id}', [OKBReplyController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('o-k-b-topic')->name('o-k-b-topic.')->group(function () {
    Route::get('/', [OKBTopicController::class, 'index'])->name('index');
    Route::get('/{id}', [OKBTopicController::class, 'show'])->name('show');
    Route::patch('/{id}', [OKBTopicController::class, 'signal'])->name('signal')->middleware('auth:api');
});