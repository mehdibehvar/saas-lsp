<?php

use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Admin\FormFieldController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Admin\FormFieldValueController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Admin\AssessmentStepController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Admin\InterviewAnswerSheetController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Admin\AssessmentController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Admin\AnswerSheetController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Admin\QuestionController;
use Illuminate\Support\Facades\Route;

Route::prefix('form-field')->name('form-field.')->middleware('auth:api')->group(function () {
    Route::get('/', [FormFieldController::class, 'index'])->name('index');
    Route::get('/{id}', [FormFieldController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [FormFieldController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [FormFieldController::class, 'signal'])->name('signal');
    Route::post('/', [FormFieldController::class, 'store'])->name('store');
    Route::put('/{id}', [FormFieldController::class, 'update'])->name('update');
    Route::delete('/{id}', [FormFieldController::class, 'delete'])->name('delete');
});
Route::prefix('form-field-value')->name('form-field-value.')->middleware('auth:api')->group(function () {
    Route::get('/', [FormFieldValueController::class, 'index'])->name('index');
    Route::get('/{id}', [FormFieldValueController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [FormFieldValueController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [FormFieldValueController::class, 'signal'])->name('signal');
    Route::post('/', [FormFieldValueController::class, 'store'])->name('store');
    Route::put('/{id}', [FormFieldValueController::class, 'update'])->name('update');
    Route::delete('/{id}', [FormFieldValueController::class, 'delete'])->name('delete');
});
Route::prefix('assessment-step')->name('assessment-step.')->middleware('auth:api')->group(function () {
    Route::get('/', [AssessmentStepController::class, 'index'])->name('index');
    Route::get('/{id}', [AssessmentStepController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [AssessmentStepController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AssessmentStepController::class, 'signal'])->name('signal');
    Route::post('/', [AssessmentStepController::class, 'store'])->name('store');
    Route::put('/{id}', [AssessmentStepController::class, 'update'])->name('update');
    Route::delete('/{id}', [AssessmentStepController::class, 'delete'])->name('delete');
});
Route::prefix('interview-answer-sheet')->name('interview-answer-sheet.')->middleware('auth:api')->group(function () {
    Route::get('/', [InterviewAnswerSheetController::class, 'index'])->name('index');
    Route::get('/{id}', [InterviewAnswerSheetController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [InterviewAnswerSheetController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [InterviewAnswerSheetController::class, 'signal'])->name('signal');
    Route::post('/', [InterviewAnswerSheetController::class, 'store'])->name('store');
    Route::put('/{id}', [InterviewAnswerSheetController::class, 'update'])->name('update');
    Route::delete('/{id}', [InterviewAnswerSheetController::class, 'delete'])->name('delete');
});
Route::prefix('assessment')->name('assessment.')->middleware('auth:api')->group(function () {
    Route::get('/', [AssessmentController::class, 'index'])->name('index');
    Route::get('/{id}', [AssessmentController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [AssessmentController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AssessmentController::class, 'signal'])->name('signal');
    Route::post('/', [AssessmentController::class, 'store'])->name('store');
    Route::put('/{id}', [AssessmentController::class, 'update'])->name('update');
    Route::delete('/{id}', [AssessmentController::class, 'delete'])->name('delete');
});
Route::prefix('answer-sheet')->name('answer-sheet.')->middleware('auth:api')->group(function () {
    Route::get('/', [AnswerSheetController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswerSheetController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [AnswerSheetController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AnswerSheetController::class, 'signal'])->name('signal');
    Route::post('/', [AnswerSheetController::class, 'store'])->name('store');
    Route::put('/{id}', [AnswerSheetController::class, 'update'])->name('update');
    Route::delete('/{id}', [AnswerSheetController::class, 'delete'])->name('delete');
});
Route::prefix('question')->name('question.')->middleware('auth:api')->group(function () {
    Route::get('/', [QuestionController::class, 'index'])->name('index');
    Route::get('/{id}', [QuestionController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [QuestionController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [QuestionController::class, 'signal'])->name('signal');
    Route::post('/', [QuestionController::class, 'store'])->name('store');
    Route::put('/{id}', [QuestionController::class, 'update'])->name('update');
    Route::delete('/{id}', [QuestionController::class, 'delete'])->name('delete');
});