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

use App\Core\Quiz\View\UserParticipateQuizForm;
use Illuminate\Support\Facades\Blade;
use App\Providers\BaseServiceProvider as ServiceProvider;

class QuizServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Quiz';

    protected string $moduleNameLower = 'quiz';

    public function register()
    {
        $this->app->register(QuizRouteServiceProvider::class);
        $this->app->register(QuizEventServiceProvider::class);
        $this->app->register(QuizPoliciesServiceProvider::class);
    }

    public function boot()
    {
        $this->loadMigrationsFrom(core_path('Quiz/Database/Migrations'));

        $this->registerOneTimeOperations(core_path( 'Quiz/OneTimeOperations'));

        Blade::components([
            'user-participate-quiz-form' => UserParticipateQuizForm::class,
        ]);
    }
}
