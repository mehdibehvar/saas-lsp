<?php

use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Http\Controllers\UnitAssignmentConditionsController;
use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Unit\Http\Controllers\UnitController;

Route::prefix('gamification/unit')
    ->name('gamification.unit.')
    ->group(function () {
        Route::get('list', [UnitController::class, 'list'])
            ->can('viewAny', Unit::class)
            ->name('list');

        Route::get('add', [UnitController::class, 'add'])
            ->can('create', Unit::class)
            ->name('add');

        Route::post('add', [UnitController::class, 'createOrUpdate'])
            ->can('create', Unit::class)
            ->name('store');

        Route::get('{unit}/edit', [UnitController::class, 'edit'])
            ->can('update', 'unit')
            ->name('edit');

        Route::post('{unit}/edit', [UnitController::class, 'createOrUpdate'])
            ->can('update', 'unit')
            ->name('update');

        Route::post('{unit}/delete', [UnitController::class, 'delete'])
            ->can('delete', 'unit')
            ->name('delete');
    });

// Unit assignment conditions route
Route::prefix('gamification/unit/assignment-conditions')
    ->name('gamification.unitAssignmentCondition.')
    ->group(function () {
        Route::get('{unit}', [UnitAssignmentConditionsController::class, 'list'])
            ->can('view', 'unit')
            ->name('list');

        Route::post('{unit}', [UnitAssignmentConditionsController::class, 'createOrUpdate'])
            ->can('update', 'unit')
            ->name('store');

        Route::get('{unit}/{unitAssignmentCondition}/edit', [UnitAssignmentConditionsController::class, 'edit'])
            ->can('update', 'unit')
            ->name('edit');

        Route::post('{unit}/{unitAssignmentCondition}/update', [UnitAssignmentConditionsController::class, 'createOrUpdate'])
            ->can('update', 'unit')
            ->name('update');

        Route::post('{unitAssignmentCondition}/delete', [UnitAssignmentConditionsController::class, 'delete'])
            ->can('update', 'unit')
            ->name('delete');

        Route::post('{unit}/update-form', [UnitAssignmentConditionsController::class, 'updateForm'])
            ->can('update', 'unit')
            ->name('updateForm');
    });
