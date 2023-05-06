<?php

use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/quiz')
    ->name('core.quiz.')
    ->group(function () {
        Route::get('manager', [QuizController::class, 'manager'])
            ->can('manage', Quiz::class)
            ->name('manager');

        Route::post('{quiz}/update', [QuizController::class, 'createOrUpdate'])
            ->can('update', 'quiz')
            ->name('update');
    });
