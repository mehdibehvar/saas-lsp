<?php

use Illuminate\Support\Facades\Route;
use Modules\Survey\Http\Controllers\SurveyController;

Route::prefix('app/survey')->name('survey.')->group(function () {
    Route::get('list', [SurveyController::class, "index"])->name('list');
    Route::get('add', [SurveyController::class, 'add'])->name('add');
    Route::post('create', [SurveyController::class, 'create'])->name('create');
    Route::get('{survey}/edit', [SurveyController::class, 'edit'])->name('edit');
    Route::post('{survey}/update', [SurveyController::class, 'update'])->name('update');
});
