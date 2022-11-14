<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Http\Controllers\OpenTopicController;
use Modules\Support\Http\Controllers\ShowSingleTopicController;
use Modules\Support\Http\Controllers\TopicListingController;

// Topic routes
Route::prefix('app')->group(function () {
    Route::get('support', [TopicListingController::class, 'execute']);
    Route::get('support/all', [TopicListingController::class, 'all']);
    Route::get('topics/delete/{id}', [TopicListingController::class, 'delete']);
    Route::get('topics/{id}', [ShowSingleTopicController::class, 'execute']);
    Route::post('topics/{id}/replies', [ReplyToTopicController::class, 'execute']);
    Route::post('topic/{id}/edit', [OpenTopicController::class, 'edit']);
    Route::post('product-items/{id}/topics', [OpenTopicController::class, 'execute']);
});

// Replies routes
Route::post('app/replies/{id}/rate', [RateReplyController::class, 'execute']);
Route::post('app/replies/{id}/verify', [VerifyReplyController::class, 'execute']);
Route::post('app/reply/{id}/edit', [ReplyToTopicController::class, 'edit']);
