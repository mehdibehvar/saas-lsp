<?php

use Illuminate\Support\Facades\Route;
use App\Modules\HR\Shared\Http\Controllers\EmployeeController;
use App\Modules\HR\Shared\Http\Controllers\CareerPositionController;
use App\Modules\HR\Shared\Http\Controllers\TeamController;

Route::get('a', function () {
    foreach (routes() as $menuTitle => $subMenus) {
        $currentModule = modules($menuTitle);
        if (!menu()->canUserSeeThePlatformMenu($currentModule) and $currentModule->slug == 'platform') {
            continue;
        }

        echo '<div class="accordion ' . menu()->expandMenu($currentModule) . '">';

        if (!menu()->canSeeTheModule($currentModule)) {
            continue;
        }

        echo '<div class="label">
                <i class="icon ' . FAKER('icon') . '-r' . '"></i>
                <span class="text">' . $currentModule->name_fa . '</span>
            </div>';

        foreach ($subMenus as $subMenu) {
            if (!menu()->isSubModuleReady($subMenu, $currentModule)) {
                continue;
            }
            echo ' <a href="' . $subMenu['url'] . '" class="' . menu()->activeSubModule($subMenu, $currentModule) . ' mergin-left:20px">
                    <i class="icon ' . $subMenu['icon'] . '"></i>
                    <span class="text">' . $subMenu['title'] . '</span>
                </a> <br>';
        }
    }
})->withoutMiddleware('dash.auth');

Route::prefix('hr')->group(function () {
//    Route::get('/', [HRController::class, 'index']);
});

Route::prefix('hr/organizational-chart')->group(function () {
    Route::get('list', function () {
        return view('modules.hr.organizational-chart.list');
    })->name('hr.organizational.chart.list');
});

Route::prefix('hr/employees')->group(function () {
    Route::get('list', [EmployeeController::class, 'index'])->name('hr.employees.list');
    Route::get('add', [EmployeeController::class, 'addOrEditForm'])->name('hr.employees.add');
    Route::post('create-or-update', [EmployeeController::class, 'createOrUpdate'])->name('hr.employees.create-or-update');
    Route::get('{employee:id?}/edit', [EmployeeController::class, 'addOrEditForm'])->name('hr.employees.edit');
    Route::get('select', [EmployeeController::class, 'getForSelect'])->name('hr.employees.getForSelect');
});

Route::prefix('hr/position')->group(function () {
    Route::get('list', [CareerPositionController::class, 'index'])
        ->name('hr.position.list');

    Route::get('add', [CareerPositionController::class, 'addOrEdit'])
        ->name('hr.position.add');

    Route::post('create-or-update', [CareerPositionController::class, 'createOrUpdate'])
        ->name('hr.position.create-or-update');

    Route::get('{position:id}/edit', [CareerPositionController::class, 'addOrEdit'])
        ->name('hr.position.edit');

    Route::get('getForSelect', [CareerPositionController::class, 'getForSelect'])
        ->name('hr.position.getForSelect');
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
