<?php

use App\Core\Quiz\Http\Controllers\API\V3\Client\AnswerController;
use App\Core\Quiz\Http\Controllers\API\V3\Client\QuestionController;
use App\Core\Quiz\Http\Controllers\API\V3\Client\QuizController;
use App\Core\Quiz\Http\Controllers\API\V3\Client\AnswersheetController;
use Illuminate\Support\Facades\Route;

Route::prefix('quiz')->name('quiz.')->middleware('auth:api')->group(function () {
//    Route::get('/', [QuizController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [QuizController::class, 'show'])->name('show');
//    Route::patch('/{id}', [QuizController::class, 'signal'])->name('signal');
});
//Route::prefix('question')->name('question.')->middleware(['auth:api', 'quiz-access'])->group(function () {
//    Route::get('/', [QuestionController::class, 'index'])->name('index');
//    Route::get('/{id}/{field?}', [QuestionController::class, 'show'])->name('show');
//});
Route::prefix('answersheet')->name('answersheet.')->middleware(['auth:api', 'quiz-access'])->group(function () {
    Route::get('/', [AnswersheetController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AnswersheetController::class, 'show'])->name('show');
    Route::post('/', [AnswersheetController::class, 'store'])->name('store');
});
Route::prefix('answer')->name('answer.')->middleware(['auth:api', 'quiz-access'])->group(function () {
    Route::get('/', [AnswerController::class, 'index'])->name('index');
//    Route::get('/{id}/{field?}', [AnswerController::class, 'show'])->name('show');
    Route::post('/', [AnswerController::class, 'store'])->name('store');
    Route::patch('/{id}', [AnswerController::class, 'signal'])->name('signal');
});
