<?php

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Http\Controllers\AnswerController;
use App\Core\Quiz\Http\Controllers\AnswersheetController;
use App\Core\Quiz\Http\Controllers\UserParticipateQuizController;
use App\Core\Quiz\Http\Controllers\QuestionController;
use App\Core\Quiz\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/quiz')
    ->name('core.quiz.')
    ->group(function () {
        Route::get('list', [QuizController::class, 'list'])
            ->can('viewAny', Quiz::class)
            ->name('list');

        Route::get('manager', [QuizController::class, 'manager'])
            ->can('manage', Quiz::class)
            ->name('manager');

        Route::post('{quiz}/update', [QuizController::class, 'update'])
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
            ->can('create', Question::class.',quiz')
            ->name('store');

        Route::post('{quiz}/{question}/update', [QuestionController::class, 'createOrUpdate'])
            ->can('update', Question::class.',quiz')
            ->name('update');

/*        Route::post('{question}/toggle/status', [QuestionController::class, 'toggleStatus'])
            ->can('update', 'question')
            ->name('toggleStatus');*/

        Route::post('{question}/delete', [QuestionController::class, 'delete'])
            ->can('delete', 'question')
            ->name('delete');
    });

Route::prefix('core/quiz/answersheet')
    ->name('core.quiz.answersheet.')
    ->group(function () {
        Route::get('list', [AnswersheetController::class, 'list'])
            ->can('viewAny', Answersheet::class)
            ->name('list');

        Route::get('{id}', [AnswersheetController::class, 'show'])
            ->can('view', Answersheet::class.',id')
            ->name('show');

        Route::post('{id}', [AnswersheetController::class, 'update'])
            ->can('update', Answersheet::class.',id')
            ->name('update');

        Route::get('next/{quiz_id}', [AnswersheetController::class, 'next'])
            ->can('view', Answersheet::class)
            ->name('next');
    });

// Manage user answer in panel
Route::prefix('core/quiz/answer')
    ->name('core.quiz.answer.')
    ->group(function () {
        Route::get('list', [AnswerController::class, 'list'])
            ->can('viewAny', Answer::class)
            ->name('list');

        Route::post('{answer}/correcting', [AnswerController::class, 'correction'])
            ->can('correction', 'answer')
            ->name('correction');

        Route::post('{answer}/delete', [AnswerController::class, 'delete'])
            ->can('delete', 'answer')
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
