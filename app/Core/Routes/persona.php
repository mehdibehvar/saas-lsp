<?php

use Core\Persona\Http\Controllers\PersonaController;
use Core\Persona\Http\Controllers\UserQuestionController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/persona')
    ->name('core.persona.')
    ->group(function () {
        Route::get('list', [PersonaController::class, 'list'])
            ->name('list');

        Route::get('add', [PersonaController::class, 'add'])
            ->name('add');
        Route::post('add', [PersonaController::class, 'createOrUpdate']);

        Route::get('{id}/edit', [PersonaController::class, 'edit'])
            ->name('edit');
        Route::post('{id}/edit', [PersonaController::class, 'createOrUpdate']);

        Route::post('{id}/delete', [PersonaController::class, 'delete'])
            ->name('delete');
    });

Route::prefix('app/core/question')
    ->name('core.question.')
    ->group(function () {
    Route::get('list', [UserQuestionController::class, 'list'])
        ->name('list');

    Route::get('add', [UserQuestionController::class, 'add'])
        ->name('add');
    Route::post('add', [UserQuestionController::class, 'createOrUpdate']);

    Route::get('{id}/edit', [UserQuestionController::class, 'edit'])
        ->name('edit');
    Route::post('{id}/edit', [UserQuestionController::class, 'createOrUpdate']);

    Route::post('{id}/delete', [UserQuestionController::class, 'delete'])
        ->name('delete');
    Route::post('bulk/delete', [UserQuestionController::class, 'bulkDelete'])
        ->name('bulkDelete');
});

Route::prefix('app/quizzes')->group(function () {
    Route::get('persona', [PersonaController::class, 'showQuiz'])
        ->name('quiz.participate');
    Route::post('persona', [PersonaController::class, 'storeQuiz'])
        ->name('quiz.participate');
});
