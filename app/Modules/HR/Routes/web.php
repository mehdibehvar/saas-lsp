<?php

use Illuminate\Support\Facades\Route;
use Modules\HR\Http\Controllers\HRController;

Route::prefix('hr')->group(function() {
    Route::get('/', [HRController::class, 'index']);
});

Route::prefix('hr/organizational-chart')->group(function () {
    Route::get('list', function () {
        return app_view('module.hr.organizational-chart.list');
    })->name('hr.organizational.chart.list');
});

Route::prefix('hr/employees')->group(function () {
    Route::get('list', function () {
        return app_view('module.hr.employees.list');
    })->name('hr.employees.list');
    Route::get('add', function () {
        return app_view('module.hr.employees.form-add');
    })->name('hr.employees.add');
});

Route::prefix('hr/position')->group(function () {
    Route::get('list', function () {
        return app_view('module.hr.position.list');
    })->name('hr.position.list');
    Route::get('add', function () {
        return app_view('module.hr.position.form-add');
    })->name('hr.position.add');
});

Route::prefix('hr/department')->group(function () {
    Route::get('list', function () {
        return app_view('module.hr.department.list');
    })->name('hr.department.list');
    Route::get('add', function () {
        return app_view('module.hr.department.form-add');
    })->name('hr.department.add');
});

Route::prefix('hr/competency')->group(function () {
    Route::get('list', function () {
        return app_view('module.hr.competency.list');
    })->name('hr.competency.list');
    Route::get('add', function () {
        return app_view('module.hr.competency.form-add');
    })->name('hr.competency.add');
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
