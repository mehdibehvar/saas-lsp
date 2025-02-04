<?php

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Support\Facades\Route;
use App\Modules\HR\Shared\Http\Controllers\EmployeeController;
use App\Modules\HR\Shared\Http\Controllers\CareerPositionController;
use App\Modules\HR\Shared\Http\Controllers\TeamController;

Route::prefix('hr')->group(function () {
//    Route::get('/', [HRController::class, 'index']);
});

Route::prefix('hr/organizational-chart')->group(function () {
    Route::get('list', function () {
        return view('modules.hr.organizational-chart.list');
    })->name('hr.organizational.chart.list');
});

Route::prefix('hr/employees')->name('hr.employees.')->group(function () {
    Route::get('list', [EmployeeController::class, 'index'])->name('list');
    Route::get('add', [EmployeeController::class, 'addOrEditForm'])->name('add');
    Route::post('create-or-update', [EmployeeController::class, 'createOrUpdate'])
        ->can('create', Employee::class)
        ->name('create-or-update');
    Route::get('{employee:id?}/edit', [EmployeeController::class, 'addOrEditForm'])->name('edit');
    Route::get('select', [EmployeeController::class, 'getForSelect'])->name('getForSelect');
});

Route::prefix('hr/position')->name('hr.position.')->group(function () {
    Route::get('list', [CareerPositionController::class, 'index'])
        ->name('list');

    Route::get('add', [CareerPositionController::class, 'addOrEdit'])
        ->name('add');

    Route::post('create-or-update', [CareerPositionController::class, 'createOrUpdate'])
        ->name('create-or-update');

    Route::get('{position:id}/edit', [CareerPositionController::class, 'addOrEdit'])
        ->name('edit');

    Route::get('getForSelect', [CareerPositionController::class, 'getForSelect'])
        ->name('getForSelect');
});

Route::prefix('hr/competency')->group(function () {
    Route::get('list', function () {
        return view('modules.hr.competency.list');
    })->name('hr.competency.list');
    Route::get('add', function () {
        return view('modules.hr.competency.form-add');
    })->name('hr.competency.add');
});

Route::prefix('hr/team')->group(function () {
    Route::get('list', [TeamController::class, 'index'])->name('hr.team.list');
    Route::get('add', [TeamController::class, 'add'])->name('hr.team.add');
    Route::post('create-or-update', [TeamController::class, 'createOrUpdate'])->name('hr.team.create-or-update');
    Route::get('{id}/edit', [TeamController::class, 'edit'])->name('hr.team.edit');
});

Route::prefix('hr/recruitment')->group(function () {
    Route::get('list', function () {
        return view('modules.hr.recruitment.list');
    })->name('hr-recruitment-list');
});

Route::prefix('hr/siba')->group(function () {
    Route::get('list', function () {
        return view('modules.hr.siba.list');
    })->name('hr-siba-list');
});

Route::prefix('hr')->group(function () {
    Route::get('reports', function () {
        return view('modules.hr.reports');
    })->name('hr-reports');
    Route::get('setting', function () {
        return view('modules.hr.setting');
    })->name('hr-setting');
});
