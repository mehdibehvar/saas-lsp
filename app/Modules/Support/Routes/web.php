<?php

use App\Modules\Support\Entities\Community;
use App\Modules\Support\Http\Controllers\CommunityController;
use App\Modules\Support\Http\Controllers\SupportReportController;
use Illuminate\Support\Facades\Route;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Controllers\ReplyController;
use App\Modules\Support\Http\Controllers\TopicController;

Route::prefix('app/support/topic')
    ->name('support.topic.')
    ->group(function () {
        Route::get('list', [TopicController::class, 'list'])
            ->can('viewAny', Topic::class)
            ->name('list');

        Route::get('{topic}/screen', [TopicController::class, 'screen'])
            ->can('view', 'topic')
            ->name('screen');

        Route::get('add', [TopicController::class, 'add'])
            ->can('create', Topic::class)
            ->name('add');

        Route::post('add', [TopicController::class, 'createOrUpdate'])
            ->can('create', Topic::class)
            ->name('store');

        Route::post('{topic}/edit', [TopicController::class, 'createOrUpdate'])
            ->can('update', 'topic')
            ->name('update');

        Route::post('{topic}/delete', [TopicController::class, 'delete'])
            ->can('delete', 'topic')
            ->name('delete');

        Route::post('{topic}/close', [TopicController::class, 'close'])
            ->can('close', 'topic')
            ->name('close');

        Route::post('{topic}/like', [TopicController::class, 'like'])
            ->can('like', 'topic')
            ->name('like');
    });

Route::prefix('app/support')
    ->group(function () {
    Route::get('reports', [SupportReportController::class, 'screen'])
        ->name('support.reports');

        Route::post('reports/filter-most-active-users', [SupportReportController::class, 'filterMostActiveUsers'])
            ->name('support.reports.filterMostActiveUsers');

        Route::post('reports/filter-most-liked-topics', [SupportReportController::class, 'filterMostLikedTopics'])
            ->name('support.reports.filterMostLikedTopics');

        Route::post('reports/filter-most-replies-topics', [SupportReportController::class, 'filterMostRepliesTopics'])
            ->name('support.reports.filterMostRepliesTopics');

        Route::post('reports/filter-most-visited-topics', [SupportReportController::class, 'filterMostVisitedTopics'])
            ->name('support.reports.filterMostVisitedTopics');

    Route::get('setting', function () {
        return app_view('module.support.setting');
    })->name('support.setting');
});

// Replies routes
Route::prefix('app/support/topic/{topic}')
    ->name('support.topic.')
    ->group(function () {
        Route::post('reply', [ReplyController::class, 'reply'])
            ->can('create', Reply::class.',topic')
            ->name('reply');

        Route::post('{reply}/edit', [ReplyController::class, 'update'])
            ->can('update', Reply::class.',topic,reply')
            ->name('reply.update');

        Route::post('{reply}/delete', [ReplyController::class, 'delete'])
            ->can('delete', Reply::class.',topic,reply')
            ->name('reply.delete');

        Route::post('{reply}/verify', [ReplyController::class, 'verify'])
            ->can('verify', Reply::class.',topic,reply')
            ->name('reply.verify');

        Route::post('{reply}/like', [ReplyController::class, 'like'])
            ->can('like', Reply::class.',topic,reply')
            ->name('reply.like');
    });

Route::prefix('app/support/community')
    ->name('support.community.')
    ->group(function () {
        Route::get('list', [CommunityController::class, 'list'])
            ->can('viewAny', Community::class)
            ->name('list');

        Route::get('add', [CommunityController::class, 'add'])
            ->can('create', Community::class)
            ->name('add');

        Route::post('add', [CommunityController::class, 'createOrUpdate'])
            ->can('create', Community::class)
            ->name('store');

        Route::post('{community}/edit', [CommunityController::class, 'createOrUpdate'])
            ->can('update', 'community')
            ->name('update');

        Route::post('{community}/delete', [CommunityController::class, 'delete'])
            ->can('delete', 'community')
            ->name('delete');
    });
