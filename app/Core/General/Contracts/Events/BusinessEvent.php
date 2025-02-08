<?php

namespace App\Core\General\Contracts\Events;

use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\TargetUsers;

interface BusinessEvent
{
    public static function toPersian(): string;

    public static function entityVarName(): string;

    public static function actionConditions(): ActionConditions;

    public static function targetUsers(): TargetUsers;

    public static function customVariables(): array;

    public static function actorVariables(): array;

    public static function globalVariables(): array;
}
