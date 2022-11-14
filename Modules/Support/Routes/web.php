<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Http\Controllers\RateReplyController;
use Modules\Support\Http\Controllers\TopicController;
use Modules\Support\Http\Controllers\SingleTopicController;
use Modules\Support\Http\Controllers\TopicListingController;
use Modules\Support\Http\Controllers\VerifyReplyController;

// Topic routes
Route::prefix('app')->group(function () {
    Route::get('support', [TopicListingController::class, 'execute'])
        ->name('support');

    Route::get('support/all', [TopicListingController::class, 'all'])
        ->name('support.all');

    Route::get('topics/{id}', [SingleTopicController::class, 'single'])
        ->name('support.single');

    Route::get('topics/toggle/{id}', [SingleTopicController::class, 'toggleSubject'])
        ->name('support.toggleSubject');

    Route::get('topics/delete/{id}', [SingleTopicController::class, 'delete'])
        ->name('support.delete');

    Route::get('topics/delete/{id}/{reply_id}', [SingleTopicController::class, 'deleteReply'])
        ->name('support.reply.delete');

    Route::post('product-items/{id}/topics', [TopicController::class, 'open']);
    Route::post('topic/{id}/edit', [TopicController::class, 'edit']);

    Route::post('topics/{id}/replies', [ReplyToTopicController::class, 'execute']);
});

// Replies routes
Route::prefix('app')->group(function () {
    Route::post('replies/{id}/rate', [RateReplyController::class, 'execute']);
    Route::post('replies/{id}/verify', [VerifyReplyController::class, 'execute']);
    Route::post('reply/{id}/edit', [ReplyToTopicController::class, 'edit']);
});
