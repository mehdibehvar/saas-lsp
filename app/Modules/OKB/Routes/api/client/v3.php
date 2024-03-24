<?php

use App\Modules\OKB\Http\Controllers\API\V3\Client\OKBReplyController;
use App\Modules\OKB\Http\Controllers\API\V3\Client\OKBTopicController;
use Illuminate\Support\Facades\Route;

Route::prefix('topic')->name('topic.')->group(function () {
    Route::get('/', [OKBTopicController::class, 'index'])->name('index');
});