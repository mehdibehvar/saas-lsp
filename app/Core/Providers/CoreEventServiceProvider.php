<?php

namespace App\Core\Providers;

use App\Core\Access\Events\UserAccessUpdated;
use App\Core\Access\Listeners\UpdateUserPermissions;
use App\Providers\EventServiceProvider;

class CoreEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        UserAccessUpdated::class => [UpdateUserPermissions::class],
    ];
}
