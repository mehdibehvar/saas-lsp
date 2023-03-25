<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Survey\Http\Controllers\API\SurveyController;

Route::prefix('survey')->group(function () {
    Route::get('', [SurveyController::class, 'list']);
    Route::get('{id}', [SurveyController::class, 'find']);
});
