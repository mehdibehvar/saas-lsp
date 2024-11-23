<?php

use App\Modules\Survey\Http\Controllers\API\V3\Admin\CandidateController;
use App\Modules\Survey\Http\Controllers\API\V3\Admin\SurveyItemController;
use App\Modules\Survey\Http\Controllers\API\V3\Admin\SurveyAnswersheetController;
use App\Modules\Survey\Http\Controllers\API\V3\Admin\SurveyController;
use App\Modules\Survey\Http\Controllers\API\V3\Admin\SurveyOptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('candidate')->name('candidate.')->middleware('auth:api')->group(function () {
    Route::get('/', [CandidateController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [CandidateController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [CandidateController::class, 'show'])->name('show');
    Route::patch('/{id}', [CandidateController::class, 'signal'])->name('signal');
    Route::post('/', [CandidateController::class, 'store'])->name('store');
    Route::put('/{id}', [CandidateController::class, 'update'])->name('update');
    Route::delete('/{id}', [CandidateController::class, 'delete'])->name('delete');
});
Route::prefix('survey-item')->name('survey-item.')->middleware('auth:api')->group(function () {
    Route::get('/', [SurveyItemController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [SurveyItemController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [SurveyItemController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyItemController::class, 'signal'])->name('signal');
    Route::post('/', [SurveyItemController::class, 'store'])->name('store');
    Route::put('/{id}', [SurveyItemController::class, 'update'])->name('update');
    Route::delete('/{id}', [SurveyItemController::class, 'delete'])->name('delete');
});
Route::prefix('survey-answersheet')->name('survey-answersheet.')->middleware('auth:api')->group(function () {
    Route::get('/', [SurveyAnswersheetController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [SurveyAnswersheetController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [SurveyAnswersheetController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyAnswersheetController::class, 'signal'])->name('signal');
    Route::post('/', [SurveyAnswersheetController::class, 'store'])->name('store');
    Route::put('/{id}', [SurveyAnswersheetController::class, 'update'])->name('update');
    Route::delete('/{id}', [SurveyAnswersheetController::class, 'delete'])->name('delete');
});
Route::prefix('survey')->name('survey.')->middleware('auth:api')->group(function () {
    Route::get('/', [SurveyController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [SurveyController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [SurveyController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyController::class, 'signal'])->name('signal');
    Route::post('/', [SurveyController::class, 'store'])->name('store');
    Route::put('/{id}', [SurveyController::class, 'update'])->name('update');
    Route::delete('/{id}', [SurveyController::class, 'delete'])->name('delete');
});
Route::prefix('survey-option')->name('survey-option.')->middleware('auth:api')->group(function () {
    Route::get('/', [SurveyOptionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [SurveyOptionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [SurveyOptionController::class, 'show'])->name('show');
    Route::patch('/{id}', [SurveyOptionController::class, 'signal'])->name('signal');
    Route::post('/', [SurveyOptionController::class, 'store'])->name('store');
    Route::put('/{id}', [SurveyOptionController::class, 'update'])->name('update');
    Route::delete('/{id}', [SurveyOptionController::class, 'delete'])->name('delete');
});