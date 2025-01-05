<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;

class EventActorExtractor
{
    public static function getActor(BusinessEvent $businessEvent): ?User
    {
        return $businessEvent->user ?? null;
    }
}
