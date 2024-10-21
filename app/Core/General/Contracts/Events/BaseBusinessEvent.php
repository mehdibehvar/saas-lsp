<?php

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
            'actor.id' => function (self $event) {
                return BusinessEventUtil::getActor($event)?->id;
            },
            'actor.display_name' => function (self $event) {
                return BusinessEventUtil::getActor($event)?->display_name;
            },
            'actor.email' => function (self $event) {
                return BusinessEventUtil::getActor($event)?->email;
            },
            'actor.mobile' => function (self $event) {
                return BusinessEventUtil::getActor($event)?->mobile;
            },
        ];
    }

    public function filterRecipients(array $users): array
    {
        return $users;
    }

    public function notificationDelay(): int
    {
        return 0;
    }
}
