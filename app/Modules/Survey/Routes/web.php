<?php

use App\Modules\Survey\Http\Controllers\Admin\CandidateController;
use App\Modules\Survey\Http\Controllers\Admin\SurveyController;
use App\Modules\Survey\Http\Controllers\Admin\SurveyItemController;
use App\Modules\Survey\Http\Controllers\Admin\SurveyAnswersheetController;
use App\Modules\Survey\Http\Controllers\Front\SurveyController as FrontSurveyController;
use Illuminate\Support\Facades\Route;


//Survey Platform
Route::prefix('survey')->group(function () {
    Route::get('list', [SurveyController::class, "list"])->name('survey.list');
    Route::get('add', [SurveyController::class, 'add'])->name('survey.add');
    Route::post('create', [SurveyController::class, 'create'])->name('survey.create');
    Route::get('{survey}/edit', [SurveyController::class, 'edit'])->name('survey.edit');
    Route::post('{survey}/update', [SurveyController::class, 'update'])->name('survey.update');
    Route::post('{survey}/delete', [SurveyController::class, 'delete'])->name('survey.delete');
    Route::get('{survey}/scoring/edit', [SurveyController::class, 'editScoring'])->name('survey.scoring.edit');
    Route::post('{survey}/scoring/update', [SurveyController::class, 'updateScoring'])->name('survey.scoring.update');
});

// Survey Candidates
Route::prefix('survey/candidate')->group(function () {
    Route::get('list', [CandidateController::class, "list"])->name('survey.candidate.list');
    Route::get('add', [CandidateController::class, 'add'])->name('survey.candidate.add');
    Route::post('create', [CandidateController::class, 'create'])->name('survey.candidate.create');
    Route::get('{candidate}/edit', [CandidateController::class, 'edit'])->name('survey.candidate.edit');
    Route::post('{candidate}/update', [CandidateController::class, 'update'])->name('survey.candidate.update');
    Route::post('{candidate}/delete', [CandidateController::class, 'delete'])->name('survey.candidate.delete');
});

Route::prefix('survey/item')->group(function () {
    Route::get('{survey}/list', [SurveyItemController::class, 'list'])->name('survey.item.list');
    Route::post('{survey}/add', [SurveyItemController::class, 'add'])->name('survey.item.add');
    Route::post('{survey}/reorder', [SurveyItemController::class, 'reorder'])->name('survey.item.reorder');
    Route::post('{survey}/update', [SurveyItemController::class, 'update'])->name('survey.item.update');
    Route::post('{survey}/delete', [SurveyItemController::class, 'delete'])->name('survey.item.delete');
});


Route::prefix('survey/answers')->group(function () {
    Route::get('list', [SurveyAnswersheetController::class, 'list'])->name('survey.answers.list');
    Route::get('{id}/show', [SurveyAnswersheetController::class, 'show'])->name('survey.answers.show');
});

/*Route::prefix('survey')->group(function () {
    Route::get('reports', function () {
        return app_view('module.survey.reports');
    })->name('survey-reports');
    Route::get('setting', function () {
        return app_view('module.survey.setting');
    })->name('survey-setting');
});*/


//Front Routes
Route::prefix('frontend')->group(function () {
    Route::get('/survey/{slug}', [FrontSurveyController::class, 'index'])->name('front.survey.form');
    Route::post('/survey/{slug}/next', [FrontSurveyController::class, 'next'])->name('front.survey.next');
    Route::post('/survey/{slug}/update', [FrontSurveyController::class, 'update'])->name('front.survey.update');
});
