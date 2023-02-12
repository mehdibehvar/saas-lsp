<?php

use App\Modules\Gamification\Http\Controllers\GamificationBadgeController;
use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Http\Controllers\GamificationGiftController;
use App\Modules\Gamification\Http\Controllers\GamificationUnitController;

Route::prefix('gamification/unit')
    ->name('gamification.unit.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('list', [GamificationUnitController::class, 'list'])
            ->name('list');

        Route::get('add', [GamificationUnitController::class, 'add'])
            ->name('add');

        Route::post('add', [GamificationUnitController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{gamificationUnit}/edit', [GamificationUnitController::class, 'edit'])
            ->name('edit');

        Route::post('{gamificationUnit}/edit', [GamificationUnitController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{gamificationUnit}/delete', [GamificationUnitController::class, 'delete'])
            ->name('delete');

        Route::get('{gamificationUnit}/assignment-conditions', [GamificationUnitController::class, 'assignmentConditions'])
            ->name('assignmentConditions');

        Route::post('{gamificationUnit}/assignment-conditions', [GamificationUnitController::class, 'storeAssignmentConditions'])
            ->name('storeAssignmentConditions');
    });

Route::prefix('gamification/badge')
    ->middleware('auth')
    ->name('gamification.badge.')
    ->group(function () {
        Route::get('list', [GamificationBadgeController::class, 'list'])
            ->name('list');

        Route::get('add', [GamificationBadgeController::class, 'add'])
            ->name('add');

        Route::post('add', [GamificationBadgeController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{gamificationBadge}/edit', [GamificationBadgeController::class, 'edit'])
            ->name('edit');

        Route::post('{gamificationBadge}/edit', [GamificationBadgeController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{gamificationBadge}/delete', [GamificationBadgeController::class, 'delete'])
            ->name('delete');
    });

Route::prefix('gamification/gift')
    ->name('gamification.gift.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('list', [GamificationGiftController::class, 'list'])
            ->name('list');

        Route::get('add', [GamificationGiftController::class, 'add'])
            ->name('add');

        Route::post('add', [GamificationGiftController::class, 'createOrUpdate'])
            ->name('store');

        Route::get('{gamificationGift}/edit', [GamificationGiftController::class, 'edit'])
            ->name('edit');

        Route::post('{gamificationGift}/edit', [GamificationGiftController::class, 'createOrUpdate'])
            ->name('update');

        Route::post('{gamificationGift}/delete', [GamificationGiftController::class, 'delete'])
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
