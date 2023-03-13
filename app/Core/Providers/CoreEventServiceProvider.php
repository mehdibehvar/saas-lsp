<?php

namespace App\Core\Providers;

use App\Core\Access\Events\UserPositionUpdated;
use App\Core\Access\Listeners\UpdateUserPermissions;
use App\Providers\EventServiceProvider;

class CoreEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        UserPositionUpdated::class => [UpdateUserPermissions::class],
    ];
}
