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

use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Http\Controllers\API\CommunityController;
use App\Modules\Support\Http\Controllers\API\TopicController as APITopicController;
use App\Modules\Support\Http\Controllers\ReplyController;
use Illuminate\Support\Facades\Route;

Route::prefix('support/topic')->group(static function (): void {
    Route::get('rich', [APITopicController::class, 'rich']);
    Route::get('', [APITopicController::class, 'list']);
    Route::get('{id}', [APITopicController::class, 'find']);
    Route::get('{topic:id}/related-topics', [APITopicController::class, 'relatedTopics']);
    Route::get('{topic:id}/participants', [APITopicController::class, 'participants']);
    Route::post('', [APITopicController::class, 'create'])
        ->middleware('auth:sanctum')
    ;
});

Route::prefix('support/topic/{topic:id}/reply')->middleware('auth:sanctum')->group(static function (): void {
    Route::post('', [ReplyController::class, 'reply']);

    Route::put('{reply:id}', [ReplyController::class, 'update'])
        ->can('update', Reply::class . ',topic,reply')
    ;

    Route::post('{reply:id}', [ReplyController::class, 'like']);

    Route::delete('{reply:id}', [ReplyController::class, 'delete'])
        ->can('delete', Reply::class . ',topic,reply')
    ;

    Route::put('{reply:id}/verify', [ReplyController::class, 'verify'])
        ->can('verify', Reply::class . ',topic,reply')
    ;
});

Route::prefix('support/community')->group(static function (): void {
    Route::get('', [CommunityController::class, 'list']);
    Route::get('rich', [CommunityController::class, 'rich']);
    Route::get('stats', [CommunityController::class, 'stats']);
    Route::get('random-users', [CommunityController::class, 'randomUsers']);
    Route::get('{id}', [CommunityController::class, 'find']);
    Route::get('{id}/topics', [CommunityController::class, 'topics']);
    Route::get('{id}/best-users', [CommunityController::class, 'bestUsers']);
    Route::get('{idOrSlug}/best-topics', [CommunityController::class, 'bestTopics']);
});
