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

use App\Core\Persona\Entities\Persona;
use App\Core\Persona\Http\Controllers\PersonaController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/persona')
    ->name('core.persona.')
    ->group(static function (): void {
        Route::get('list', [PersonaController::class, 'list'])
            ->can('viewAny', Persona::class)
            ->name('list')
        ;

        Route::get('add', [PersonaController::class, 'add'])
            ->can('create', Persona::class)
            ->name('add')
        ;

        Route::post('add', [PersonaController::class, 'createOrUpdate'])
            ->can('create', Persona::class)
            ->name('store')
        ;

        Route::get('{persona}/edit', [PersonaController::class, 'edit'])
            ->can('update', 'persona')
            ->name('edit')
        ;

        Route::post('{persona}/edit', [PersonaController::class, 'createOrUpdate'])
            ->can('update', 'persona')
            ->name('update')
        ;

        Route::post('{persona}/delete', [PersonaController::class, 'delete'])
            ->can('delete', 'persona')
            ->name('delete')
        ;

        Route::get('quiz/{persona}', [PersonaController::class, 'showQuiz'])
            ->can('quiz', 'persona')
            ->name('quiz')
        ;

        Route::post('quiz/{persona}', [PersonaController::class, 'storeQuiz'])
            ->can('quiz', 'persona')
        ;

        Route::get('/get-for-select', [PersonaController::class, 'getForSelect'])
            ->name('getForSelect');
    });
