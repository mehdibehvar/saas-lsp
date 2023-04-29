<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Dashboard\Http\Controllers\DashboardController;

Route::prefix('dashboard')->group(function() {
    Route::get('/', [DashboardController::class, 'index']);
});

Route::prefix('dashboard')->group(function () {
    Route::get('subscriber', function () {
        return view('module.dashboard.subscriber');
    })->name('dashboard.subscriber');
    Route::get('marketing_manager', function () {
        return view('module.dashboard.marketing-manager');
    })->name('dashboard.marketing.manager');
    Route::get('administrator', function () {
        return view('module.dashboard.administrator');
    })->name('dashboard.administrator');
    Route::get('teacher', function () {
        return view('module.dashboard.teacher');
    })->name('dashboard.teacher');
    Route::get('mentor', function () {
        return view('module.dashboard.mentor');
    })->name('dashboard.mentor');
});

Route::get('/', function (){
    return view('module.dashboard.subscriber');
})->name('index')->middleware('auth');
