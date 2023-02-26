<?php

namespace App\Core\General\Contracts\Events;

abstract class BaseBusinessEvent implements BusinessEvent
{
    public static function conditions(): array
    {
        return [];
    }
}
