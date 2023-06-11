<?php

namespace App\Core\Providers;

use App\Core\Access\Events\UserPositionUpdated;
use App\Core\Access\Listeners\UpdateUserPermissions;
use App\Core\Quiz\Events\AnswerCorrected;
use App\Core\Quiz\Listeners\UpdateAnswersheet;
use App\Providers\EventServiceProvider;

class CoreEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        UserPositionUpdated::class => [UpdateUserPermissions::class],
        AnswerCorrected::class => [UpdateAnswersheet::class],
    ];
}
