<?php

use Illuminate\Support\Facades\Route;
use App\Modules\OKB\Http\Controllers\API\OKBTopicController as APIOKBTopicController;

Route::prefix('v1/okb')->group(function () {
    Route::get('{id}', [APIOKBTopicController::class, 'find']);
    Route::get('', [APIOKBTopicController::class, 'list']);
});
