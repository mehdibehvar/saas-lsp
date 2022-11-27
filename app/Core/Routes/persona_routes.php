<?php

use Core\Persona\Http\Controllers\Persona\CreatePersonaController;
use Core\Persona\Http\Controllers\PersonaQuizController;
use Core\Persona\Http\Controllers\UserQuestions\CreateUserQuestionController;
use Core\Persona\Http\Controllers\Persona\DeletePersonaController;
use Core\Persona\Http\Controllers\UserQuestions\DeleteUserQuestionController;
use Core\Persona\Http\Controllers\Persona\EditPersonaController;
use Core\Persona\Http\Controllers\UserQuestions\EditUserQuestionController;
use Core\Persona\Http\Controllers\Persona\PersonasController;
use Core\Persona\Http\Controllers\UserQuestions\UserQuestionsController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/personas')->group(function () {
    Route::get('', [PersonasController::class, 'list'])
        ->name('personas');

    Route::view('create', 'Core::persona.create')
        ->name('persona.create');
    Route::post('create', [CreatePersonaController::class, 'store'])
        ->name('persona.store');

    Route::get('edit/{id}', [EditPersonaController::class, 'editForm'])
        ->name('persona.edit');
    Route::post('update/{id}', [EditPersonaController::class, 'update'])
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
    Route::post('create', [CreateUserQuestionController::class, 'store'])
        ->name('persona.store');

    Route::get('edit/{id}', [EditUserQuestionController::class, 'editForm'])
        ->name('persona.edit');
    Route::post('update/{id}', [EditPersonaController::class, 'update'])
        ->name('persona.update');

    Route::post('delete/{id}', [DeleteUserQuestionController::class, 'delete'])
        ->name('persona.delete');
    Route::post('bulk/delete', [DeletePersonaController::class, 'bulkDelete'])
        ->name('persona.bulkDelete');
});

Route::prefix('app/quizzes')->group(function () {
    Route::get('persona', [PersonaQuizController::class, 'show'])
        ->name('quiz.participate');
    Route::post('persona', [PersonaQuizController::class, 'store'])
        ->name('quiz.participate');
});
