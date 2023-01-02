<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Entities\Reply;
use Modules\Support\Entities\Topic;
use Modules\Support\Http\Controllers\ReplyController;
use Modules\Support\Http\Controllers\TopicController;

Route::prefix('app/support/topic')
    ->middleware('auth')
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

        Route::post('{topic}/vote', [TopicController::class, 'vote'])
            ->can('vote', 'topic')
            ->name('vote');
    });

Route::prefix('app/support')->group(function () {
    Route::get('reports', function () {
        return app_view('module.support.reports');
    })->name('support.reports');
    Route::get('setting', function () {
        return app_view('module.support.setting');
    })->name('support.setting');
});

// Replies routes
Route::prefix('app/support/topic/{topic}')
    ->name('support.topic.')
    ->group(function () {
        Route::post('reply', [ReplyController::class, 'reply'])
            ->can('create', Reply::class)
            ->name('reply');

        Route::post('{reply}/edit', [ReplyController::class, 'update'])
            ->can('update', 'reply')
            ->name('reply.update');

        Route::post('{reply}/delete', [ReplyController::class, 'delete'])
            ->can('delete', 'reply')
            ->name('reply.delete');

        Route::post('{reply}/verify', [ReplyController::class, 'verify'])
            ->can('verify', 'reply')
            ->name('reply.verify');

        Route::post('{reply}/vote', [ReplyController::class, 'vote'])
            ->can('vote', 'reply')
            ->name('reply.vote');
    });
