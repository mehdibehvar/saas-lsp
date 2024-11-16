<?php

use App\Modules\Survey\Http\Controllers\API\V3\Client\CandidateController;
use App\Modules\Survey\Http\Controllers\API\V3\Client\SurveyItemController;
use App\Modules\Survey\Http\Controllers\API\V3\Client\SurveyAnswersheetController;
use App\Modules\Survey\Http\Controllers\API\V3\Client\SurveyController;
use App\Modules\Survey\Http\Controllers\API\V3\Client\SurveyOptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('candidate')->name('candidate.')->group(function () {
    Route::get('/', [CandidateController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CandidateController::class, 'show'])->name('show');
    Route::patch('/{id}', [CandidateController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('survey-item')->name('survey-item.')->group(function () {
    Route::get('/', [SurveyItemController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SurveyItemController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyItemController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('survey-answersheet')->name('survey-answersheet.')->group(function () {
    Route::get('/', [SurveyAnswersheetController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SurveyAnswersheetController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyAnswersheetController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('survey')->name('survey.')->group(function () {
    Route::get('/', [SurveyController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SurveyController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('survey-option')->name('survey-option.')->group(function () {
    Route::get('/', [SurveyOptionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [SurveyOptionController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyOptionController::class, 'signal'])->name('signal')->middleware('auth:api');
});