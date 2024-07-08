<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\BPMS\Http\Controllers\PresentTopicController;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Controllers\CommunityController;
use App\Modules\Support\Http\Controllers\ReplyController;
use App\Modules\Support\Http\Controllers\SupportReportController;
use App\Modules\Support\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

Route::prefix('support/topic')
    ->name('support.topic.')
    ->group(static function (): void {
        Route::get('list', [PresentTopicController::class, 'list'])
            ->can('viewAny', Topic::class)
            ->name('list')
        ;

        Route::get('{topic}/screen', [PresentTopicController::class, 'screen'])
            ->can('view', 'topic')
            ->name('screen')
        ;

        Route::get('add', [PresentTopicController::class, 'add'])
            ->can('create', Topic::class)
            ->name('add')
        ;

        Route::post('add', [TopicController::class, 'create'])
            ->can('create', Topic::class)
            ->name('store')
        ;

        Route::post('update', [TopicController::class, 'update'])
            ->can('update', Topic::class)
            ->name('update')
        ;

        Route::post('{topic}/edit', [TopicController::class, 'createOrUpdate'])
            ->can('update', 'topic')
            ->name('update')
        ;

        Route::post('{topic}/delete', [TopicController::class, 'delete'])
            ->can('delete', 'topic')
            ->name('delete')
        ;

        Route::post('{topic}/close', [TopicController::class, 'close'])
            ->can('close', 'topic')
            ->name('close')
        ;

        Route::post('{topic}/like', [TopicController::class, 'like'])
            ->can('like', 'topic')
            ->name('like')
        ;
    })
;

Route::prefix('support')
    ->name('support.')
    ->group(static function (): void {
        Route::get('reports', [SupportReportController::class, 'screen'])
            ->name('reports')
        ;

        Route::post('reports/filter-most-active-users', [SupportReportController::class, 'filterMostActiveUsers'])
            ->name('reports.filterMostActiveUsers')
        ;

        Route::post('reports/filter-most-liked-topics', [SupportReportController::class, 'filterMostLikedTopics'])
            ->name('reports.filterMostLikedTopics')
        ;

        Route::post('reports/filter-most-replies-topics', [SupportReportController::class, 'filterMostRepliesTopics'])
            ->name('reports.filterMostRepliesTopics')
        ;

        Route::post('reports/filter-most-visited-topics', [SupportReportController::class, 'filterMostVisitedTopics'])
            ->name('reports.filterMostVisitedTopics')
        ;
    })
;

// Replies routes
Route::prefix('support/topic/{topic}')
    ->name('support.topic.')
    ->group(static function (): void {
        Route::post('reply', [ReplyController::class, 'reply'])
            ->can('create', Reply::class . ',topic')
            ->name('reply')
        ;

        Route::post('{reply}/edit', [ReplyController::class, 'update'])
            ->can('update', Reply::class . ',reply')
            ->name('reply.update')
        ;

        Route::post('{reply}/delete', [ReplyController::class, 'delete'])
            ->can('delete', Reply::class . ',reply')
            ->name('reply.delete')
        ;

        Route::post('{reply}/verify', [ReplyController::class, 'verify'])
            ->can('verify', Reply::class . ',topic,reply')
            ->name('reply.verify')
        ;

        Route::post('{reply}/like', [ReplyController::class, 'like'])
            ->can('like', Reply::class . ',reply')
            ->name('reply.like')
        ;
    })
;

Route::prefix('support/community')
    ->name('support.community.')
    ->group(static function (): void {
        Route::get('list', [CommunityController::class, 'list'])
            ->can('viewAny', Community::class)
            ->name('list')
        ;

        Route::get('add', [CommunityController::class, 'add'])
            ->can('create', Community::class)
            ->name('add')
        ;

        Route::post('add', [CommunityController::class, 'createOrUpdate'])
            ->can('create', Community::class)
            ->name('store')
        ;

        Route::post('{community}/edit', [CommunityController::class, 'createOrUpdate'])
            ->can('update', 'community')
            ->name('update');

        Route::post('{community}/delete', [CommunityController::class, 'delete'])
            ->can('delete', 'community')
            ->name('delete');
    });
