<?php

use Illuminate\Support\Facades\Route;
use App\Modules\OKB\Http\Controllers\API\OKBTopicController;

Route::prefix('v1/okb')->group(function () {
    Route::get('', [OKBTopicController::class, 'list']);
});
