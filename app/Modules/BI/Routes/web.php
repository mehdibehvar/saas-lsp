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
use Illuminate\Support\Facades\Route;

Route::prefix('bi')->group(function() {
    Route::get('/', 'BIController@index');
});

Route::prefix('dashboard')->group(function () {
    Route::get('subscriber', function () {
        return app_view('module.dashboard.subscriber');
    })->name('dashboard-subscriber');
    Route::get('marketing_manager', function () {
        return app_view('module.dashboard.marketing-manager');
    })->name('dashboard-marketing-manager');
    Route::get('administrator', function () {
        return app_view('module.dashboard.administrator');
    })->name('dashboard-administrator');
    Route::get('teacher', function () {
        return app_view('module.dashboard.teacher');
    })->name('dashboard-teacher');
    Route::get('mentor', function () {
        return app_view('module.dashboard.mentor');
    })->name('dashboard-mentor');
});
