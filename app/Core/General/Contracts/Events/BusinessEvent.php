<?php

namespace App\Core\General\Contracts\Events;

use Illuminate\Support\Collection;

interface BusinessEvent
{
    public static function toPersian(): string;

    public static function entityVarName(): string;

    public static function actionConditions(): Collection;

    public static function targetUsers(): Collection;

    public static function customVariables(): array;

    public static function actorVariables(): array;
}
