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

use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventUtility;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;

abstract class BaseBusinessEvent implements BusinessEvent
{
    public static function actionConditions(): ConditionsContract
    {
        return new ActionConditions();
    }

    public static function targetUsers(): AvailableUsersContract
    {
        return (new TargetUsers())
            ->addTargetUserItem(
                'users.id',
                new TargetUserItem(
                    'کاربر اقدام کننده',
                    static function (self $event) {
                        return $event->user ?? null;
                    }
                ),
            )
        ;
    }

    public static function customVariables(): array
    {
        return [];
    }

    public static function actorVariables(): array
    {
        return [
            '#actor.id#' => static function (self $event) {
                return EventUtility::getActor($event)?->id;
            },
            '#actor.display_name#' => static function (self $event) {
                return EventUtility::getActor($event)?->full_name;
            },
            '#actor.email#' => static function (self $event) {
                return EventUtility::getActor($event)?->email;
            },
            '#actor.mobile#' => static function (self $event) {
                return EventUtility::getActor($event)?->mobile;
            },
        ];
    }
}
