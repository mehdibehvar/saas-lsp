<?php

use Core\Persona\Http\Controllers\PersonaController;
use Core\Persona\Http\Controllers\UserQuestionController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/personas')->group(function () {
    Route::get('', [PersonaController::class, 'list'])
        ->name('personas');

    Route::view('create', 'Core::persona.create')
        ->name('persona.create');
    Route::post('create', [PersonaController::class, 'createOrUpdate'])
        ->name('persona.store');

    Route::get('edit/{id}', [PersonaController::class, 'editForm'])
        ->name('persona.edit');
    Route::post('update/{id}', [PersonaController::class, 'createOrUpdate'])
        ->name('persona.update');

    Route::post('delete/{id}', [PersonaController::class, 'delete'])
        ->name('persona.delete');
    Route::post('bulk/delete', [PersonaController::class, 'bulkDelete'])
        ->name('persona.bulkDelete');
});

Route::prefix('app/questions')->group(function () {
    Route::get('', [UserQuestionController::class, 'list'])
        ->name('personas');

    Route::view('create', 'Core::userQuestion.create')
        ->name('persona.create');
    Route::post('create', [UserQuestionController::class, 'createOrUpdate'])
        ->name('persona.store');

    Route::get('edit/{id}', [UserQuestionController::class, 'editForm'])
        ->name('persona.edit');
    Route::post('update/{id}', [UserQuestionController::class, 'createOrUpdate'])
        ->name('persona.update');

    Route::post('delete/{id}', [UserQuestionController::class, 'delete'])
        ->name('persona.delete');
    Route::post('bulk/delete', [UserQuestionController::class, 'bulkDelete'])
        ->name('persona.bulkDelete');
});

Route::prefix('app/quizzes')->group(function () {
    Route::get('persona', [PersonaController::class, 'showQuiz'])
        ->name('quiz.participate');
    Route::post('persona', [PersonaController::class, 'storeQuiz'])
        ->name('quiz.participate');
});
