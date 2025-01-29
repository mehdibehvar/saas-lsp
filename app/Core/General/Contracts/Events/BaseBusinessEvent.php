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

use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\General\Services\BusinessEvent\EventActorExtractor;

abstract class BaseBusinessEvent implements BusinessEvent
{
    public static function actionConditions(): ActionConditions
    {
        return new ActionConditions();
    }

    public static function targetUsers(): TargetUsers
    {
        return (new TargetUsers())
            ->put(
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

    public static function globalVariables(): array
    {
        return [
            '#brand_name#' => function (self $event) {
                return setting('brand_name_fa');
            },
        ];
    }

    public static function actorVariables(): array
    {
        return [
            '#actor.id#' => static function (self $event) {
                return EventActorExtractor::getActor($event)?->id;
            },
            '#actor.display_name#' => static function (self $event) {
                return EventActorExtractor::getActor($event)?->full_name;
            },
            '#actor.email#' => static function (self $event) {
                return EventActorExtractor::getActor($event)?->email;
            },
            '#actor.mobile#' => static function (self $event) {
                return EventActorExtractor::getActor($event)?->mobile;
            },
        ];
    }
}
