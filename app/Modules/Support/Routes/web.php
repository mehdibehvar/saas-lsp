<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Http\Controllers\ReplyController;
use Modules\Support\Http\Controllers\TopicController;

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
    Route::get('topics', [TopicController::class, 'list'])
        ->name('topics');

    Route::get('topics/all', [TopicController::class, 'all'])
        ->name('topics.all');

    Route::get('topics/{id}', [TopicController::class, 'single'])
        ->name('support.single');

    Route::get('topics/toggle/{id}', [TopicController::class, 'toggleSubject'])
        ->name('support.toggleSubject');

    Route::post('topics/create', [TopicController::class, 'createOrUpdate'])
        ->name('topics.create');

    Route::post('topic/edit/{id}', [TopicController::class, 'createOrUpdate'])
        ->name('topics.update');

    Route::post('topics/delete/{id}', [TopicController::class, 'delete'])
        ->name('support.delete');
});

// Replies routes
Route::prefix('app')->group(function () {
    Route::post('topics/{id}/replies', [ReplyController::class, 'reply'])
        ->name('topics.replies.store');

    Route::post('reply/{id}/edit', [ReplyController::class, 'update'])
        ->name('topics.replies.update');

    Route::post('topics/delete/{id}/{reply_id}', [ReplyController::class, 'delete'])
        ->name('topics.replies.delete');

    Route::post('replies/{id}/rate', [ReplyController::class, 'rate'])
        ->name('topics.replies.rate');

    Route::post('replies/{id}/verify', [ReplyController::class, 'verify'])
        ->name('topics.replies.verify');
});*/
