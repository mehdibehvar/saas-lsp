<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\Quiz\Http\Controllers\API\V3\Admin\AnswerController;
use App\Core\Quiz\Http\Controllers\API\V3\Admin\AnswersheetController;
use App\Core\Quiz\Http\Controllers\API\V3\Admin\QuestionController;
use App\Core\Quiz\Http\Controllers\API\V3\Admin\QuizController;
use Illuminate\Support\Facades\Route;

Route::prefix('answer')->name('answer.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [AnswerController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [AnswerController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [AnswerController::class, 'show'])->name('show');
    Route::patch('/{id}', [AnswerController::class, 'signal'])->name('signal');
    Route::post('/', [AnswerController::class, 'store'])->name('store');
    Route::put('/{id}', [AnswerController::class, 'update'])->name('update');
    Route::delete('/{id}', [AnswerController::class, 'delete'])->name('delete');
});
Route::prefix('question')->name('question.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [QuestionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [QuestionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [QuestionController::class, 'show'])->name('show');
    Route::patch('/{id}', [QuestionController::class, 'signal'])->name('signal');
    Route::post('/', [QuestionController::class, 'store'])->name('store');
    Route::put('/{id}', [QuestionController::class, 'update'])->name('update');
    Route::delete('/{id}', [QuestionController::class, 'delete'])->name('delete');
});
Route::prefix('quiz')->name('quiz.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [QuizController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [QuizController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [QuizController::class, 'show'])->name('show');
    Route::patch('/{id}', [QuizController::class, 'signal'])->name('signal');
    Route::post('/', [QuizController::class, 'store'])->name('store');
    Route::put('/{id}', [QuizController::class, 'update'])->name('update');
    Route::delete('/{id}', [QuizController::class, 'delete'])->name('delete');
});
Route::prefix('answersheet')->name('answersheet.')->middleware('auth:api')->group(static function (): void {
    Route::get('/', [AnswersheetController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [AnswersheetController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [AnswersheetController::class, 'show'])->name('show');
    Route::patch('/{id}', [AnswersheetController::class, 'signal'])->name('signal');
    Route::post('/', [AnswersheetController::class, 'store'])->name('store');
    Route::put('/{id}', [AnswersheetController::class, 'update'])->name('update');
    Route::delete('/{id}', [AnswersheetController::class, 'delete'])->name('delete');
});
