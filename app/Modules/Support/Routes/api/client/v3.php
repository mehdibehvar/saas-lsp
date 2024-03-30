<?php

use App\Modules\Support\Http\Controllers\API\V3\Client\TopicController;
use App\Modules\Support\Http\Controllers\API\V3\Client\CommunityController;
use App\Modules\Support\Http\Controllers\API\V3\Client\ReplyController;
use Illuminate\Support\Facades\Route;

Route::prefix('topic')->name('topic.')->group(function () {
    Route::get('/', [TopicController::class, 'index'])->name('index');
});