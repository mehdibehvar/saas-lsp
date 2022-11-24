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

Route::prefix('hr')->group(function() {
    Route::get('/', 'HRController@index');
});

Route::prefix('hr')->group(function () {
    Route::get('organizational-chart', function () {
        return app_view('module.accounting.organizational-chart.list');
    })->name('hr-organizational-chart');
    Route::get('staff', function () {
        return app_view('module.hr.staff');
    })->name('hr-staff');
    Route::get('recruitment', function () {
        return app_view('module.hr.recruitment');
    })->name('hr-recruitment');
    Route::get('siba', function () {
        return app_view('module.hr.siba');
    })->name('hr-siba');
    Route::get('reports', function () {
        return app_view('module.hr.reports');
    })->name('hr-reports');
    Route::get('setting', function () {
        return app_view('module.hr.setting');
    })->name('hr-setting');
});
