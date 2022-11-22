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

Route::prefix('bi')->group(function () {
    Route::get('subscriber', function () {
        return app_view('module.bi.subscriber');
    })->name('bi-subscriber');
    Route::get('marketing_manager', function () {
        return app_view('module.bi.marketing-manager');
    })->name('bi-marketing-manager');
    Route::get('administrator', function () {
        return app_view('module.bi.administrator');
    })->name('bi-administrator');
    Route::get('teacher', function () {
        return app_view('module.bi.teacher');
    })->name('bi-teacher');
    Route::get('mentor', function () {
        return app_view('module.bi.mentor');
    })->name('bi-mentor');
});
