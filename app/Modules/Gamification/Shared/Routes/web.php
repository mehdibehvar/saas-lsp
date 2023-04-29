<?php

use Illuminate\Support\Facades\Route;

Route::prefix('gamification')->group(function () {
    Route::get('reports', function () {
        return view('modules.gamification.reports');
    })->name('gamification-reports');

    Route::get('setting', function () {
        return view('modules.gamification.setting');
    })->name('gamification-setting');
});
