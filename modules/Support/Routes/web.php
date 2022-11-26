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

// Topic routes
//Route::prefix('app')->group(function () {
//    Route::get('support', [TopicListingController::class, 'list'])
//        ->name('support');
//
//    Route::get('support/all', [TopicListingController::class, 'all'])
//        ->name('support.all');
//
//    Route::get('topics/{id}', [SingleTopicController::class, 'single'])
//        ->name('support.single');
//
//    Route::get('topics/toggle/{id}', [SingleTopicController::class, 'toggleSubject'])
//        ->name('support.toggleSubject');
//
//    Route::get('topics/delete/{id}', [SingleTopicController::class, 'delete'])
//        ->name('support.delete');
//
//    Route::post('product-items/{id}/topics', [TopicController::class, 'open']);
//    Route::post('topic/{id}/edit', [TopicController::class, 'edit']);
//});

// Replies routes
//Route::prefix('app')->group(function () {
//    Route::post('topics/{id}/replies', [ReplyToTopicController::class, 'reply']);
//    Route::post('reply/{id}/edit', [ReplyToTopicController::class, 'edit']);
//    Route::post('topics/delete/{id}/{reply_id}', [ReplyToTopicController::class, 'deleteReply'])
//        ->name('support.reply.delete');
//
//    Route::post('replies/{id}/rate', [RateReplyController::class, 'rate']);
//    Route::post('replies/{id}/verify', [VerifyReplyController::class, 'verify']);
//});
