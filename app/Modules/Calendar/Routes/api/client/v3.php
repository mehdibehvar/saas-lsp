<?php

use App\Modules\Calendar\Http\Controllers\API\V3\Client\OccasionController;
use Illuminate\Support\Facades\Route;

Route::prefix('occasion')->name('occasion.')->group(function () {
    Route::get('/', [OccasionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [OccasionController::class, 'show'])->name('show');
    Route::patch('/{id}', [OccasionController::class, 'signal'])->name('signal')->middleware('auth:api');
});