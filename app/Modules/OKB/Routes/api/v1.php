<?php

use Illuminate\Support\Facades\Route;
use App\Modules\OKB\Http\Controllers\API\OKBTopicController;

Route::prefix('v1/okb')->group(function () {
    Route::get('{id}', [OKBTopicController::class, 'find']);
    Route::get('', [OKBTopicController::class, 'list']);
});
