<?php

use Illuminate\Support\Facades\Route;

Route::prefix('gamification')->group(function () {
    Route::get('reports', function () {
        return app_view('module.gamification.reports');
    })->name('gamification-reports');

    Route::get('setting', function () {
        return app_view('module.gamification.setting');
    })->name('gamification-setting');
});
