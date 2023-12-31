<?php

use App\Core\Platform\Icon\Http\Controllers\API\V3\Client\IconController;
use Illuminate\Support\Facades\Route;

Route::prefix('icon')->name('icon.')->group(function () {
    Route::get('/', [IconController::class, 'index'])->name('index');
    Route::get('/{id}', [IconController::class, 'show'])->name('show');
    Route::patch('/{id}', [IconController::class, 'signal'])->name('signal')->middleware('auth:api');
});