<?php

use App\Core\SuperType\Http\Controllers\API\V3\Client\SuperTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('super-type')->name('super-type.')->group(function () {
    Route::get('/', [SuperTypeController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SuperTypeController::class, 'show'])->name('show');
    Route::patch('/{id}', [SuperTypeController::class, 'signal'])->name('signal')->middleware('auth:api');
});