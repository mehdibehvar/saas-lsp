<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Support\Http\Controllers\API\TopicController;

Route::prefix('topic')->group(function () {
    Route::get('', [TopicController::class, 'list']);
});
