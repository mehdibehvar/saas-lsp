<?php

namespace App\Modules\Gamification\Shared\Contract;

abstract class BaseGamificationEvent implements GamificationEvent
{
    public static function requiredConditions(): array
    {
        return [];
    }
}
