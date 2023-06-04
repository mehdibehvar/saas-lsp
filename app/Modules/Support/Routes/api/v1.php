<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Support\Http\Controllers\API\TopicController as APITopicController;
use App\Modules\Support\Http\Controllers\TopicController;
use App\Modules\Support\Http\Controllers\API\CommunityController;

Route::prefix('topic')->group(function () {
    Route::get('', [APITopicController::class, 'list']);
    Route::post('', [TopicController::class, 'createOrUpdate']);
});

Route::prefix('community')->group(function () {
    Route::get('stats', [CommunityController::class, 'stats']);
});
