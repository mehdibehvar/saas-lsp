<?php

use App\Core\Quiz\Http\Controllers\API\V3\Admin\AnswerController;
use App\Core\Quiz\Http\Controllers\API\V3\Admin\QuestionController;
use App\Core\Quiz\Http\Controllers\API\V3\Admin\QuizController;
use App\Core\Quiz\Http\Controllers\API\V3\Admin\AnswerLogController;
use App\Core\Quiz\Http\Controllers\API\V3\Admin\AnswersheetController;
use Illuminate\Support\Facades\Route;

Route::prefix('answer')->name('answer.')->middleware('auth:api')->group(function () {
    Route::get('/', [AnswerController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswerController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [AnswerController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AnswerController::class, 'signal'])->name('signal');
    Route::post('/', [AnswerController::class, 'store'])->name('store');
    Route::put('/{id}', [AnswerController::class, 'update'])->name('update');
    Route::delete('/{id}', [AnswerController::class, 'delete'])->name('delete');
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
Route::prefix('quiz')->name('quiz.')->middleware('auth:api')->group(function () {
    Route::get('/', [QuizController::class, 'index'])->name('index');
    Route::get('/{id}', [QuizController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [QuizController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [QuizController::class, 'signal'])->name('signal');
    Route::post('/', [QuizController::class, 'store'])->name('store');
    Route::put('/{id}', [QuizController::class, 'update'])->name('update');
    Route::delete('/{id}', [QuizController::class, 'delete'])->name('delete');
});
Route::prefix('answer-log')->name('answer-log.')->middleware('auth:api')->group(function () {
    Route::get('/', [AnswerLogController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswerLogController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [AnswerLogController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AnswerLogController::class, 'signal'])->name('signal');
    Route::post('/', [AnswerLogController::class, 'store'])->name('store');
    Route::put('/{id}', [AnswerLogController::class, 'update'])->name('update');
    Route::delete('/{id}', [AnswerLogController::class, 'delete'])->name('delete');
});
Route::prefix('answersheet')->name('answersheet.')->middleware('auth:api')->group(function () {
    Route::get('/', [AnswersheetController::class, 'index'])->name('index');
    Route::get('/{id}', [AnswersheetController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [AnswersheetController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AnswersheetController::class, 'signal'])->name('signal');
    Route::post('/', [AnswersheetController::class, 'store'])->name('store');
    Route::put('/{id}', [AnswersheetController::class, 'update'])->name('update');
    Route::delete('/{id}', [AnswersheetController::class, 'delete'])->name('delete');
});