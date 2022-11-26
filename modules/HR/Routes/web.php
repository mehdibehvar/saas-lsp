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

Route::prefix('hr/organizational-chart')->group(function () {
    Route::get('list', function () {
        return app_view('module.accounting.organizational-chart.list');
    })->name('hr-organizational-chart-list');
});

Route::prefix('hr/staff')->group(function () {
    Route::get('list', function () {
        return app_view('module.accounting.staff.list');
    })->name('hr-staff-list');
});

Route::prefix('hr/recruitment')->group(function () {
    Route::get('list', function () {
        return app_view('module.accounting.recruitment.list');
    })->name('hr-recruitment-list');
});

Route::prefix('hr/siba')->group(function () {
    Route::get('list', function () {
        return app_view('module.hr.siba.list');
    })->name('hr-siba-list');
});

Route::prefix('hr')->group(function () {
    Route::get('reports', function () {
        return app_view('module.hr.reports');
    })->name('hr-reports');
    Route::get('setting', function () {
        return app_view('module.hr.setting');
    })->name('hr-setting');
});
