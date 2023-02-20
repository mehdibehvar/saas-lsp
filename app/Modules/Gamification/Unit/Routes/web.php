<?php

use App\Modules\Gamification\Unit\Http\Controllers\UnitAssignmentConditionsController;
use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Unit\Http\Controllers\UnitController;

Route::prefix('gamification/unit')
    ->name('gamification.unit.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('list', [UnitController::class, 'list'])
            ->name('list');

        Route::get('add', [UnitController::class, 'add'])
            ->name('add');

        Route::post('add', [UnitController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{unit}/edit', [UnitController::class, 'edit'])
            ->name('edit');

        Route::post('{unit}/edit', [UnitController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{unit}/delete', [UnitController::class, 'delete'])
            ->name('delete');
    });

// Unit assignment conditions route
Route::prefix('gamification/unit/assignment-conditions')
    ->name('gamification.unitAssignmentCondition.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('{unit}', [UnitAssignmentConditionsController::class, 'list'])
            ->name('list');

        Route::post('{unit}', [UnitAssignmentConditionsController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{unit}/{unitAssignmentCondition}/edit', [UnitAssignmentConditionsController::class, 'edit'])
            ->name('edit');

        Route::post('{unit}/{unitAssignmentCondition}/update', [UnitAssignmentConditionsController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{unitAssignmentCondition}/delete', [UnitAssignmentConditionsController::class, 'delete'])
            ->name('delete');

        Route::post('{unit}/update-form', [UnitAssignmentConditionsController::class, 'updateForm'])
            ->name('updateForm');
    });
