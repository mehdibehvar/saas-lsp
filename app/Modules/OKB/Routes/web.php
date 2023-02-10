<?php

use App\Modules\OKB\Http\Controllers\OKBReportController;
use App\Modules\OKB\Http\Controllers\OKBSettingsController;
use Illuminate\Support\Facades\Route;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Http\Controllers\OKBReplyController;
use App\Modules\OKB\Http\Controllers\OKBTopicController;
use App\Modules\OKB\Entities\OKBTopic;

Route::prefix('app/okb/topic')
    ->middleware('auth')
    ->name('okb.topic.')
    ->group(function () {
        Route::get('list', [OKBTopicController::class, 'list'])
            ->can('viewAny', OKBTopic::class)
            ->name('list');

        Route::get('{topic}/screen', [OKBTopicController::class, 'screen'])
            ->can('view', 'topic')
            ->name('screen');

        Route::get('add', [OKBTopicController::class, 'add'])
            ->can('create', OKBTopic::class)
            ->name('add');

        Route::post('add', [OKBTopicController::class, 'createOrUpdate'])
            ->can('create', OKBTopic::class)
            ->name('store');

        Route::post('{topic}/edit', [OKBTopicController::class, 'createOrUpdate'])
            ->can('update', 'topic')
            ->name('update');

        Route::post('{topic}/delete', [OKBTopicController::class, 'delete'])
            ->can('delete', 'topic')
            ->name('delete');

        Route::post('{topic}/close', [OKBTopicController::class, 'close'])
            ->can('close', 'topic')
            ->name('close');

        Route::post('{topic}/like', [OKBTopicController::class, 'like'])
            ->can('like', 'topic')
            ->name('like');
    });

Route::prefix('app/okb')
    ->middleware('auth')
    ->group(function () {
        Route::get('reports', [OKBReportController::class, 'screen'])
            ->name('okb.reports');

        Route::post('reports/filter-most-active-users', [OKBReportController::class, 'filterMostActiveUsers'])
            ->name('okb.reports.filterMostActiveUsers');

        Route::post('reports/filter-most-liked-topics', [OKBReportController::class, 'filterMostLikedTopics'])
            ->name('okb.reports.filterMostLikedTopics');

        Route::post('reports/filter-most-replies-topics', [OKBReportController::class, 'filterMostRepliesTopics'])
            ->name('okb.reports.filterMostRepliesTopics');

        Route::post('reports/filter-most-visited-topics', [OKBReportController::class, 'filterMostVisitedTopics'])
            ->name('okb.reports.filterMostVisitedTopics');

        Route::get('setting', [OKBSettingsController::class, 'screen'])
            ->name('okb.setting');
    });

// Replies routes
Route::prefix('app/okb/topic/{topic}')
    ->middleware('auth')
    ->name('okb.topic.')
    ->group(function () {
        Route::post('reply', [OKBReplyController::class, 'reply'])
            ->can('create', OKBReply::class.',topic')
            ->name('reply');

        Route::post('{reply}/edit', [OKBReplyController::class, 'update'])
            ->can('update', OKBReply::class.',topic,reply')
            ->name('reply.update');

        Route::post('{reply}/delete', [OKBReplyController::class, 'delete'])
            ->can('delete', OKBReply::class.',topic,reply')
            ->name('reply.delete');

        Route::post('{reply}/verify', [OKBReplyController::class, 'verify'])
            ->can('verify', OKBReply::class.',topic,reply')
            ->name('reply.verify');

        Route::post('{reply}/like', [OKBReplyController::class, 'like'])
            ->can('like', OKBReply::class.',topic,reply')
            ->name('reply.like');
    });
