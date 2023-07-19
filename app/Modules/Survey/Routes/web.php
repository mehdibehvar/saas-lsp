<?php

use App\Modules\Survey\Http\Controllers\Admin\CandidateController;
use App\Modules\Survey\Http\Controllers\Admin\SurveyController;
use App\Modules\Survey\Http\Controllers\Admin\SurveyItemController;
use App\Modules\Survey\Http\Controllers\Admin\SurveyAnswersheetController;
use App\Modules\Survey\Http\Controllers\Front\SurveyController as FrontSurveyController;
use Illuminate\Support\Facades\Route;

//Front Routes
Route::as('front.survey.')->prefix('form')->group(function () {
    Route::get('/result/{hash}', [FrontSurveyController::class, 'result'])->name('result');
    Route::get('{slug}', [FrontSurveyController::class, 'index'])->name('form');
    Route::post('{slug}/next', [FrontSurveyController::class, 'next'])->name('next');
    Route::post('{slug}/update', [FrontSurveyController::class, 'update'])->name('update');
    Route::post('{slug}/candidate', [FrontSurveyController::class, 'candidate'])->name('candidate');
    Route::get('{slug}/result', [FrontSurveyController::class, 'result'])->name('result');
});

// Dashboard Routes.
Route::prefix('survey')->as('survey.')->group(function () {

    Route::get('list', [SurveyController::class, "list"])->name('list');
    Route::get('add', [SurveyController::class, 'add'])->name('add');
    Route::post('create', [SurveyController::class, 'create'])->name('create');
    Route::get('{survey}/edit', [SurveyController::class, 'edit'])->name('edit');
    Route::get('{survey}/builder', [SurveyController::class, 'builder'])->name('builder');
    Route::post('{survey}/update', [SurveyController::class, 'update'])->name('update');
    Route::post('{survey}/delete', [SurveyController::class, 'delete'])->name('delete');
    Route::get('{survey}/scoring/edit', [SurveyController::class, 'editScoring'])->name('scoring.edit');
    Route::post('{survey}/scoring/update', [SurveyController::class, 'updateScoring'])->name('scoring.update');


    // Candidates
    Route::prefix('candidate')->group(function () {
        Route::get('list', [CandidateController::class, "list"])->name('candidate.list');
        Route::get('add', [CandidateController::class, 'add'])->name('candidate.add');
        Route::post('create', [CandidateController::class, 'create'])->name('candidate.create');
        Route::get('{candidate}/edit', [CandidateController::class, 'edit'])->name('candidate.edit');
        Route::post('{candidate}/update', [CandidateController::class, 'update'])->name('candidate.update');
        Route::post('{candidate}/delete', [CandidateController::class, 'delete'])->name('candidate.delete');
    });

    // Items
    Route::prefix('item')->group(function () {
        Route::get('{survey}/list', [SurveyItemController::class, 'list'])->name('item.list');
        Route::post('{survey}/add', [SurveyItemController::class, 'add'])->name('item.add');
        Route::post('{survey}/reorder', [SurveyItemController::class, 'reorder'])->name('item.reorder');
        Route::post('{survey}/update', [SurveyItemController::class, 'update'])->name('item.update');
        Route::post('{survey}/delete', [SurveyItemController::class, 'delete'])->name('item.delete');
    });

    // Answers
    Route::prefix('answer')->group(function () {
        Route::get('list', [SurveyAnswersheetController::class, 'list'])->name('answer.list');
        Route::get('{id}/show', [SurveyAnswersheetController::class, 'show'])->name('answer.show');
        Route::post('{id}/update', [SurveyAnswersheetController::class, 'update'])->name('answer.update');
    });

});

