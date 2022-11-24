<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('gamification')->group(function() {
    Route::get('/', 'GamificationController@index');
});

Route::prefix('gamification')->group(function () {
    Route::get('coins', function () {
        return app_view('module.gamification.coins.list');
    })->name('gamification-coins');
    Route::get('points', function () {
        return app_view('module.gamification.points.list');
    })->name('gamification-points');
    Route::get('badges', function () {
        return app_view('module.gamification.badges.list');
    })->name('gamification-badges');
    Route::get('reports', function () {
        return app_view('module.gamification.reports');
    })->name('gamification-reports');
    Route::get('setting', function () {
        return app_view('module.gamification.setting');
    })->name('gamification-setting');
});
