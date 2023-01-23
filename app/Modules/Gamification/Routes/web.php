<?php

use Illuminate\Support\Facades\Route;
use Modules\Gamification\Http\Controllers\GamificationController;


Route::prefix('gamification')->group(function() {
    Route::get('/', [GamificationController::class, 'index']);
});

Route::prefix('gamification/coin')->group(function () {
    Route::get('list', function () {
        return app_view('module.gamification.coin.list');
    })->name('gamification-coin-list');
});

Route::prefix('gamification/point')->group(function () {
    Route::get('list', function () {
        return app_view('module.gamification.point.list');
    })->name('gamification-point-list');
});

Route::prefix('gamification/badge')->group(function () {
    Route::get('list', function () {
        return app_view('module.gamification.badge.list');
    })->name('gamification-badge-list');
});

Route::prefix('gamification')->group(function () {
    Route::get('reports', function () {
        return app_view('module.gamification.reports');
    })->name('gamification-reports');
    Route::get('setting', function () {
        return app_view('module.gamification.setting');
    })->name('gamification-setting');
});









//Survey Module
Route::prefix('survey')->group(function () {
    Route::get('list', function () {
        return app_view('module.survey.list.list');
    })->name('survey-list');
});
