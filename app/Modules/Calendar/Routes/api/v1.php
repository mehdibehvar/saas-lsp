<?php

use App\Modules\Calendar\Http\Controllers\API\OccasionController;
use Illuminate\Support\Facades\Route;

Route::prefix('calendar/occasion')->middleware('auth:sanctum')->group(function () {
    Route::get('list', [OccasionController::class, 'list']);
    Route::post('create', [OccasionController::class, 'create']);
    Route::get('{id}/edit', [OccasionController::class, 'edit']);
    Route::post('{id}/update', [OccasionController::class, 'update']);
    Route::post('{id}/delete', [OccasionController::class, 'delete']);
});
