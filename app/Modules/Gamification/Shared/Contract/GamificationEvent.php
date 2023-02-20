<?php

namespace App\Modules\Gamification\Shared\Contract;

interface GamificationEvent
{
    public static function toPersian(): string;

    public static function entityVarName(): string;

    public static function requiredConditions(): array;
}
