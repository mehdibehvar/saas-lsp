<?php

use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Http\Controllers\PersonaController;
use Core\Persona\Http\Controllers\UserQuestionController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/persona')
    ->middleware('auth')
    ->name('core.persona.')
    ->group(function () {
        Route::get('list', [PersonaController::class, 'list'])
            ->can('viewAny', Persona::class)
            ->name('list');

        Route::get('add', [PersonaController::class, 'add'])
            ->can('create', Persona::class)
            ->name('add');

        Route::post('add', [PersonaController::class, 'createOrUpdate'])
            ->can('create', Persona::class)
            ->name('store');

        Route::get('{persona}/edit', [PersonaController::class, 'edit'])
            ->can('update', 'persona')
            ->name('edit');

        Route::post('{persona}/edit', [PersonaController::class, 'createOrUpdate'])
            ->can('update', 'persona')
            ->name('update');

        Route::post('{persona}/delete', [PersonaController::class, 'delete'])
            ->can('delete', 'persona')
            ->name('delete');
    });

Route::prefix('app/core/question')
    ->name('core.question.')
    ->group(function () {
    Route::get('list', [UserQuestionController::class, 'list'])
        ->can('viewAny', UserQuestion::class)
        ->name('list');

    Route::get('add', [UserQuestionController::class, 'add'])
        ->can('create', UserQuestion::class)
        ->name('add');
    Route::post('add', [UserQuestionController::class, 'createOrUpdate'])
        ->can('create', UserQuestion::class);

    Route::get('{userQuestion}/edit', [UserQuestionController::class, 'edit'])
        ->can('update', 'userQuestion')
        ->name('edit');
    Route::post('{userQuestion}/edit', [UserQuestionController::class, 'createOrUpdate']);

    Route::post('{userQuestion}/delete', [UserQuestionController::class, 'delete'])
        ->name('delete');
    Route::post('bulk/delete', [UserQuestionController::class, 'bulkDelete'])
        ->name('bulkDelete');
});

Route::prefix('app/core/persona')
    ->name('core.persona.')
    ->group(function () {
    Route::get('quiz/{persona}', [PersonaController::class, 'showQuiz'])
        ->name('quiz');
    Route::post('quiz/{persona}', [PersonaController::class, 'storeQuiz']);
});
