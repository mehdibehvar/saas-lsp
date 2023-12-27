<?php

use App\Core\Quiz\Http\Controllers\API\V3\Client\AnswerController;
use App\Core\Quiz\Http\Controllers\API\V3\Client\QuestionController;
use App\Core\Quiz\Http\Controllers\API\V3\Client\QuizController;
use App\Core\Quiz\Http\Controllers\API\V3\Client\AnswerLogController;
use App\Core\Quiz\Http\Controllers\API\V3\Client\AnswersheetController;
use Illuminate\Support\Facades\Route;

Route::prefix('answer')->name('answer.')->group(function () {
    Route::get('/', [AnswerController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswerController::class, 'show'])->name('show');
    Route::patch('/{id}', [AnswerController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('question')->name('question.')->group(function () {
    Route::get('/', [QuestionController::class, 'index'])->name('index');
    Route::get('/{id}', [QuestionController::class, 'show'])->name('show');
    Route::patch('/{id}', [QuestionController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('quiz')->name('quiz.')->group(function () {
    Route::get('/', [QuizController::class, 'index'])->name('index');
    Route::get('/{id}', [QuizController::class, 'show'])->name('show');
    Route::patch('/{id}', [QuizController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('answer-log')->name('answer-log.')->group(function () {
    Route::get('/', [AnswerLogController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswerLogController::class, 'show'])->name('show');
    Route::patch('/{id}', [AnswerLogController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('answersheet')->name('answersheet.')->group(function () {
    Route::get('/', [AnswersheetController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswersheetController::class, 'show'])->name('show');
    Route::patch('/{id}', [AnswersheetController::class, 'signal'])->name('signal')->middleware('auth:api');
});