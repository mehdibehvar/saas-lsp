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

namespace App\Core\User\Providers;

use App\Core\Notify\Services\SmsCode\Listeners\SmsCodeReceivedHandler;
use App\Core\User\Console\ImportDidarUsersCommand;
use App\Core\User\Console\ImportUsersCommand;
use App\Core\User\Console\UpdateUserPasswords;
use App\Core\User\Contracts\OTPGenerator;
use App\Core\User\Entities\PersonalAccessToken;
use App\Core\User\Http\Middlewares\CheckUserAccessToken;
use App\Core\User\Listeners\RegisterUserAfterReceivedSmsCode;
use App\Core\User\Services\OTPService\Generators\RealGenerator;
use App\Core\User\Services\Stat\UserStatService;
use App\Services\Stats\StatService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(core_path('User/Config/user.php'), 'user');

        $this->app->register(EventServiceProvider::class);
        $this->app->register(PoliciesServiceProvider::class);
        $this->app->bind(OTPGenerator::class, RealGenerator::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(core_path('User/Database/Migrations'));
        $this->loadTranslationsFrom(core_path('User/Resources/lang/'), 'user');

        SmsCodeReceivedHandler::addHandler(RegisterUserAfterReceivedSmsCode::class, 0);
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
        Route::pushMiddlewareToGroup('web', CheckUserAccessToken::class);

        $this->commands([
            ImportUsersCommand::class,
            ImportDidarUsersCommand::class,
            UpdateUserPasswords::class
        ]);
    }
}
