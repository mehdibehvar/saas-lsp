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
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Policies\AnswerPolicy;
use App\Core\Quiz\Policies\QuestionPolicy;
use App\Core\Quiz\Policies\QuizPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class QuizPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Quiz::class     => QuizPolicy::class,
        Question::class => QuestionPolicy::class,
        Answer::class   => AnswerPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
