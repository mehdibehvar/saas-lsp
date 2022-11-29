<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Http\Controllers\Reply\RateReplyController;
use Modules\Support\Http\Controllers\Reply\ReplyToTopicController;
use Modules\Support\Http\Controllers\Topic\TopicController;
use Modules\Support\Http\Controllers\Topic\SingleTopicController;
use Modules\Support\Http\Controllers\Topic\TopicListingController;
use Modules\Support\Http\Controllers\Reply\VerifyReplyController;

Route::prefix('support/topic')->group(function () {
    Route::get('list', function () {
        return app_view('module.support.topic.list');
    })->name('support-topic-list');
    Route::get('{id}', function () {
        return app_view('module.support.topic.single');
    })->name('support-topic-single');
});

Route::prefix('support')->group(function () {
    Route::get('reports', function () {
        return app_view('module.support.reports');
    })->name('support-reports');
    Route::get('setting', function () {
        return app_view('module.support.setting');
    })->name('support-setting');
});



/*// Topic routes
Route::prefix('app/support')->group(function () {
    Route::get('topics', [TopicListingController::class, 'list'])
        ->name('topics');

    Route::get('topics/all', [TopicListingController::class, 'all'])
        ->name('topics.all');

    Route::get('topics/{id}', [SingleTopicController::class, 'single'])
        ->name('support.single');

    Route::get('topics/toggle/{id}', [SingleTopicController::class, 'toggleSubject'])
        ->name('support.toggleSubject');

    Route::post('topics/open', [TopicController::class, 'open'])
        ->name('topics.open');

    Route::post('topic/edit/{id}', [TopicController::class, 'update'])
        ->name('topics.update');

    Route::post('topics/delete/{id}', [SingleTopicController::class, 'delete'])
        ->name('support.delete');
});

// Replies routes
Route::prefix('app')->group(function () {
    Route::post('topics/{id}/replies', [ReplyToTopicController::class, 'reply'])
        ->name('topics.replies.store');

    Route::post('reply/{id}/edit', [ReplyToTopicController::class, 'edit'])
        ->name('topics.replies.update');

    Route::post('topics/delete/{id}/{reply_id}', [ReplyToTopicController::class, 'deleteReply'])
        ->name('topics.replies.delete');

    Route::post('replies/{id}/rate', [RateReplyController::class, 'rate'])
        ->name('topics.replies.rate');

    Route::post('replies/{id}/verify', [VerifyReplyController::class, 'verify'])
        ->name('topics.replies.verify');
});*/
