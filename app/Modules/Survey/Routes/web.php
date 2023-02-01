<?php

use Illuminate\Support\Facades\Route;
use Modules\Survey\Http\Controllers\SurveyController;

/*Route::prefix('app/survey')->name('survey.')->group(function () {
    Route::get('list', [SurveyController::class, "index"])->name('list');
    Route::get('add', [SurveyController::class, 'add'])->name('add');
    Route::post('create', [SurveyController::class, 'create'])->name('create');
    Route::get('{survey}/edit', [SurveyController::class, 'edit'])->name('edit');
    Route::post('{survey}/update', [SurveyController::class, 'update'])->name('update');
});*/


//Survey Module
Route::prefix('survey')->group(function () {
    Route::get('list', [SurveyController::class, "list"])->name('survey.list');
    Route::get('add', [SurveyController::class, 'add'])->name('survey.add');
    Route::post('create', [SurveyController::class, 'create'])->name('survey.create');
    Route::get('{survey}/edit', [SurveyController::class, 'edit'])->name('survey.edit');
    Route::post('{survey}/update', [SurveyController::class, 'update'])->name('survey.update');
    Route::post('{survey}/delete', [SurveyController::class, 'delete'])->name('survey.delete');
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
        return app_view('module.survey.reports');
    })->name('survey-reports');
    Route::get('setting', function () {
        return app_view('module.survey.setting');
    })->name('survey-setting');
});
