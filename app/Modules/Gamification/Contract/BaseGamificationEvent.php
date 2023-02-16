<?php

namespace App\Modules\Gamification\Contract;

abstract class BaseGamificationEvent implements GamificationEvent
{
    public static function requiredConditions(): array
    {
        return [];
    }
}
