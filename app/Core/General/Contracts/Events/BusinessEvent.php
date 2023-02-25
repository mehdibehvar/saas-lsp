<?php

namespace App\Core\General\Contracts\Events;

interface BusinessEvent
{
    public static function toPersian(): string;

    public static function entityVarName(): string;

    public static function requiredConditions(): array;
}
