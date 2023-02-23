<?php

namespace App\Modules\Gamification\Shared\Contract;

interface GamificationEvent
{
    public static function gamificationConditions(): array;
}
