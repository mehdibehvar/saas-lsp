<?php

namespace App\Core\General\Contracts\Events;

interface BusinessEvent
{
    public static function toPersian(): string;

    public static function entityVarName(): string;

    public static function conditions(): array;

    public static function customVariables(): array;

    public static function actorVariables(): array;
}
