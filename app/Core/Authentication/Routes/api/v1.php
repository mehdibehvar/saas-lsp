<?php

use Illuminate\Support\Facades\Route;

Route::prefix('core/auth')
    ->group(function () {
        Route::get('logout', [AuthController::class, 'logout'])
            ->name('logout')
            ->middleware('auth');
    });
