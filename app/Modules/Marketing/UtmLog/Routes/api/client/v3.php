<?php

use App\Modules\Marketing\UtmLog\Http\Controllers\API\V3\Client\UtmLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('utm-log')->name('utm-log.')->group(function () {
    Route::get('/', [UtmLogController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UtmLogController::class, 'show'])->name('show');
    Route::patch('/{id}', [UtmLogController::class, 'signal'])->name('signal')->middleware('auth:api');
});