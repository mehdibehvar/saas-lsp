<?php

use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Client\FormFieldController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Client\FormFieldValueController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Client\AssessmentStepController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Client\InterviewAnswerSheetController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Client\AssessmentController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Client\AnswerSheetController;
use App\Modules\LMS\Assessment\Http\Controllers\API\V3\Client\QuestionController;
use Illuminate\Support\Facades\Route;

Route::prefix('form-field')->name('form-field.')->group(function () {
    Route::get('/', [FormFieldController::class, 'index'])->name('index');
    Route::get('/{id}', [FormFieldController::class, 'show'])->name('show');
    Route::patch('/{id}', [FormFieldController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('form-field-value')->name('form-field-value.')->group(function () {
    Route::get('/', [FormFieldValueController::class, 'index'])->name('index');
    Route::get('/{id}', [FormFieldValueController::class, 'show'])->name('show');
    Route::patch('/{id}', [FormFieldValueController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('assessment-step')->name('assessment-step.')->group(function () {
    Route::get('/', [AssessmentStepController::class, 'index'])->name('index');
    Route::get('/{id}', [AssessmentStepController::class, 'show'])->name('show');
    Route::patch('/{id}', [AssessmentStepController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('interview-answer-sheet')->name('interview-answer-sheet.')->group(function () {
    Route::get('/', [InterviewAnswerSheetController::class, 'index'])->name('index');
    Route::get('/{id}', [InterviewAnswerSheetController::class, 'show'])->name('show');
    Route::patch('/{id}', [InterviewAnswerSheetController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('assessment')->name('assessment.')->group(function () {
    Route::get('/', [AssessmentController::class, 'index'])->name('index');
    Route::get('/{id}', [AssessmentController::class, 'show'])->name('show');
    Route::patch('/{id}', [AssessmentController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('answer-sheet')->name('answer-sheet.')->group(function () {
    Route::get('/', [AnswerSheetController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswerSheetController::class, 'show'])->name('show');
    Route::patch('/{id}', [AnswerSheetController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('question')->name('question.')->group(function () {
    Route::get('/', [QuestionController::class, 'index'])->name('index');
    Route::get('/{id}', [QuestionController::class, 'show'])->name('show');
    Route::patch('/{id}', [QuestionController::class, 'signal'])->name('signal')->middleware('auth:api');
});