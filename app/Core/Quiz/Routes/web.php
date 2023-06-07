<?php

use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Http\Controllers\AnswerController;
use App\Core\Quiz\Http\Controllers\UserParticipateQuizController;
use App\Core\Quiz\Http\Controllers\QuestionController;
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

Route::prefix('core/quiz/question')
    ->name('core.quiz.question.')
    ->group(function () {
        Route::get('get-for-select', [QuestionController::class, 'getForSelect'])
            ->can('viewAny', Question::class)
            ->name('getForSelect');

        Route::post('{quiz}/add', [QuestionController::class, 'createOrUpdate'])
            ->can('create', Question::class)
            ->name('store');

        Route::post('{quiz}/{question}/update', [QuestionController::class, 'createOrUpdate'])
            ->can('update', 'question')
            ->name('update');

        Route::post('{question}/toggle/status', [QuestionController::class, 'toggleStatus'])
            ->can('update', 'question')
            ->name('toggleStatus');

        Route::post('{question}/delete', [QuestionController::class, 'delete'])
            ->can('delete', 'question')
            ->name('delete');
    });

// Manage user answer in panel
Route::prefix('core/quiz/answer')
    ->name('core.quiz.answer.')
    ->group(function () {
        Route::post('{answer}/update', [AnswerController::class, 'update'])
            // TODO: Add Policy for update answer
            ->name('update');

        Route::post('{answer}/delete', [AnswerController::class, 'delete'])
            // TODO: Add Policy for delete answer
            ->name('delete');
    });

// When user participate in the quiz
Route::prefix('core/quiz/participate')
    ->name('core.quiz.participate.')
    ->group(function () {
        Route::post('{quiz}/store', [UserParticipateQuizController::class, 'store'])
            ->can('participate', 'quiz')
            ->name('store');
    });
