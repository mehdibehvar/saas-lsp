<?php

use App\Core\Platform\Http\Controllers\API\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('platform')
    ->group(function () {
        Route::get('settings', [SettingController::class, 'list']);
    });
