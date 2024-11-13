<?php

use App\Core\AutoAction\Http\Controllers\API\V3\Client\AutoActionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auto-action')->name('auto-action.')->group(function () {
    Route::get('/', [AutoActionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AutoActionController::class, 'show'])->name('show');
    Route::patch('/{id}', [AutoActionController::class, 'signal'])->name('signal')->middleware('auth:api');
});