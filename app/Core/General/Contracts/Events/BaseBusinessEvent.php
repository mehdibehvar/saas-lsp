<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\General\Contracts\Events;

use App\Core\Platform\Event\Utilities\BusinessEventUtil;

abstract class BaseBusinessEvent implements BusinessEvent
{
    public static function conditions(): array
    {
        return [];
    }

    public static function customVariables(): array
    {
        return [];
    }

    public static function actorVariables(): array
    {
        return [
            'actor.id' => static function (self $event) {
                return BusinessEventUtil::getActor($event)?->id;
            },
            'actor.display_name' => static function (self $event) {
                return BusinessEventUtil::getActor($event)?->full_name;
            },
            'actor.email' => static function (self $event) {
                return BusinessEventUtil::getActor($event)?->email;
            },
            'actor.mobile' => static function (self $event) {
                return BusinessEventUtil::getActor($event)?->mobile;
            },
        ];
    }
}
