<?php

use Core\Persona\Http\Controllers\Persona\StorePersonaController;
use Core\Persona\Http\Controllers\PersonaQuizController;
use Core\Persona\Http\Controllers\Persona\DeletePersonaController;
use Core\Persona\Http\Controllers\UserQuestions\DeleteUserQuestionController;
use Core\Persona\Http\Controllers\Persona\PersonasController;
use Core\Persona\Http\Controllers\UserQuestions\StoreUserQuestionController;
use Core\Persona\Http\Controllers\UserQuestions\UserQuestionsController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/personas')->group(function () {
    Route::get('', [PersonasController::class, 'list'])
        ->name('personas');

    Route::view('create', 'Core::persona.create')
        ->name('persona.create');
    Route::post('create', [StorePersonaController::class, 'store'])
        ->name('persona.store');

    Route::get('edit/{id}', [PersonasController::class, 'editForm'])
        ->name('persona.edit');
    Route::post('update/{id}', [StorePersonaController::class, 'store'])
        ->name('persona.update');

    Route::post('delete/{id}', [DeletePersonaController::class, 'delete'])
        ->name('persona.delete');
    Route::post('bulk/delete', [DeletePersonaController::class, 'bulkDelete'])
        ->name('persona.bulkDelete');
});

Route::prefix('app/questions')->group(function () {
    Route::get('', [UserQuestionsController::class, 'list'])
        ->name('personas');

    Route::view('create', 'Core::userQuestion.create')
        ->name('persona.create');
    Route::post('create', [StoreUserQuestionController::class, 'store'])
        ->name('persona.store');

    Route::get('edit/{id}', [UserQuestionsController::class, 'editForm'])
        ->name('persona.edit');
    Route::post('update/{id}', [StoreUserQuestionController::class, 'store'])
        ->name('persona.update');

    Route::post('delete/{id}', [DeleteUserQuestionController::class, 'delete'])
        ->name('persona.delete');
    Route::post('bulk/delete', [DeleteUserQuestionController::class, 'bulkDelete'])
        ->name('persona.bulkDelete');
});

Route::prefix('app/quizzes')->group(function () {
    Route::get('persona', [PersonaQuizController::class, 'show'])
        ->name('quiz.participate');
    Route::post('persona', [PersonaQuizController::class, 'store'])
        ->name('quiz.participate');
});
