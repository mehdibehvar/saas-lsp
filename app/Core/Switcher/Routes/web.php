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

Route::prefix('core/switcher')
    ->name('core.switcher.')
    ->group(function (){
       Route::get('index', [\App\Core\Switcher\Http\Controllers\SwitcherController::class, 'index'])->name('index');
         Route::post('change-active-database', [\App\Core\Switcher\Http\Controllers\SwitcherController::class, 'changeActiveDatabase'])->name('change-active-database');
    });
