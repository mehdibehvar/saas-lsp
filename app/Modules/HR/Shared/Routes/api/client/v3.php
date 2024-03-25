<?php

use App\Modules\HR\Shared\Http\Controllers\API\V3\Client\JobPositionController;
use Illuminate\Support\Facades\Route;

Route::prefix('job-position')->name('job-position.')->group(function () {
    Route::get('/', [JobPositionController::class, 'index'])->name('index');
});