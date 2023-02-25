<?php

namespace App\Core\General\Contracts\Events;

abstract class BaseBusinessEvent implements BusinessEvent
{
    public static function notificationConditions(): array
    {
        return [];
    }

    public static function gamificationConditions(): array
    {
        return [];
    }
}
