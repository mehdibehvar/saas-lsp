<?php

use App\Modules\Gamification\Http\Controllers\BadgeController;
use App\Modules\Gamification\Http\Controllers\UnitAssignmentConditionsController;
use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Http\Controllers\GiftController;
use App\Modules\Gamification\Http\Controllers\UnitController;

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

Route::prefix('gamification/badge')
    ->middleware('auth')
    ->name('gamification.badge.')
    ->group(function () {
        Route::get('list', [BadgeController::class, 'list'])
            ->name('list');

        Route::get('add', [BadgeController::class, 'add'])
            ->name('add');

        Route::post('add', [BadgeController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{badge}/edit', [BadgeController::class, 'edit'])
            ->name('edit');

        Route::post('{badge}/edit', [BadgeController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{badge}/delete', [BadgeController::class, 'delete'])
            ->name('delete');
    });

Route::prefix('gamification/gift')
    ->name('gamification.gift.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('list', [GiftController::class, 'list'])
            ->name('list');

        Route::get('add', [GiftController::class, 'add'])
            ->name('add');

        Route::post('add', [GiftController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{gift}/edit', [GiftController::class, 'edit'])
            ->name('edit');

        Route::post('{gift}/edit', [GiftController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{gift}/delete', [GiftController::class, 'delete'])
            ->name('delete');
    });

Route::prefix('gamification')->group(function () {
    Route::get('reports', function () {
        return app_view('module.gamification.reports');
    })->name('gamification-reports');

    Route::get('setting', function () {
        return app_view('module.gamification.setting');
    })->name('gamification-setting');
});

//Survey Module
Route::prefix('survey')->group(function () {
    Route::get('list', function () {
        return app_view('module.survey.list.list');
    })->name('survey-list');
    Route::get('add', function () {
        return app_view('module.survey.list.form-add');
    })->name('survey-add');
    Route::get('editor/{id}', function () {
        return app_view('module.survey.list.form-editor');
    })->name('survey-editor');
});

Route::prefix('survey/answers')->group(function () {
    Route::get('list', function () {
        return app_view('module.survey.answers.list');
    })->name('survey-answers-list');
    Route::get('answer-sheet/{id}', function () {
        return app_view('module.survey.answers.answer-sheet');
    })->name('survey-answers-answer-sheet');
});

Route::prefix('survey/candidate')->group(function () {
    Route::get('list', function () {
        return app_view('module.survey.candidate.list');
    })->name('survey-candidate-list');
    Route::get('add', function () {
        return app_view('module.survey.candidate.form-add');
    })->name('survey-candidate-add');
    Route::get('edit/{id}', function () {
        return app_view('module.survey.candidate.form-add');
    })->name('survey-candidate-edit');
});

Route::prefix('survey')->group(function () {
    Route::get('reports', function () {
        abort(404);

        return app_view('module.survey.reports');
    })->name('survey-reports');
    Route::get('setting', function () {
        abort(404);

        return app_view('module.survey.setting');
    })->name('survey-setting');
});
