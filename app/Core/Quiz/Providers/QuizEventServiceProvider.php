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

namespace App\Core\Quiz\Providers;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Events\AnswerCorrected;
use App\Core\Quiz\Events\AnswerStored;
use App\Core\Quiz\Listeners\UpdateAnswersheet;
use App\Core\Quiz\Observers\AnswerObserver;
use App\Core\Quiz\Observers\AnswersheetObserver;
use App\Core\Quiz\Observers\QuestionObserver;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class QuizEventServiceProvider extends ServiceProvider
{
    protected $listen = [
        AnswerCorrected::class => [
            UpdateAnswersheet::class,
        ],
        AnswerStored::class => [
            UpdateAnswersheet::class,
        ],
    ];

    protected $observers = [
        Answer::class => [
            AnswerObserver::class,
        ],
        Question::class => [
            QuestionObserver::class,
        ],
        Answersheet::class => [
            AnswersheetObserver::class,
        ],
    ];
}
