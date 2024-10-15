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

use App\Core\User\Entities\User;
use App\Core\User\Entities\UserLastActivityLog;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Observers\UserLastActivityLogObserver;
use App\Core\User\Observers\UserObserver;
use App\Modules\CMS\Jobs\UpdateUserPostComments;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $observers = [
        User::class => [
            UserObserver::class,
        ],
        UserLastActivityLog::class => [
            UserLastActivityLogObserver::class,
        ],
    ];

    protected $listen = [
        UserRegistered::class => [
            UpdateUserPostComments::class,
        ],
    ];
}
