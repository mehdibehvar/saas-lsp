<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Support\Http\Controllers\API\TopicController as APITopicController;
use App\Modules\Support\Http\Controllers\TopicController;

Route::prefix('topic')->group(function () {
    Route::get('', [APITopicController::class, 'list']);
    Route::post('', [TopicController::class, 'createOrUpdate']);
});
