<?php

use App\Core\Platform\Http\Controllers\API\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('platform')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::post('settings', [SettingController::class, 'get']);
    });
