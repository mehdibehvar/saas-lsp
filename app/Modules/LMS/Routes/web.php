<?php

use Illuminate\Support\Facades\Route;

Route::prefix('lms/mentor')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.mentor.list');
    })->name('lms-mentor-list');
});

Route::prefix('lms/qc')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.qc.list');
    })->name('lms-qc-list');
});

Route::prefix('lms/document')->group(function () {
    Route::get('list', function () {
        abort(404);
//        return app_view('module.lms.document.list');
    })->name('lms-document-list');
});

Route::prefix('lms')->group(function () {
    Route::get('reports', function () {
        return app_view('module.lms.reports');
    })->name('lms-reports');
    Route::get('setting', function () {
        return app_view('module.lms.setting');
    })->name('lms-setting');
});

Route::prefix('lms/career-path')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.career-path.list');
    })->name('lms.career.path.list');
    Route::get('add', function () {
        return app_view('module.lms.career-path.add-form');
    })->name('lms.career.path.add');
    Route::get('{id}/edit', function () {
        return app_view('module.lms.career-path.add-form');
    })->name('lms.career.path.edit');
});
