<?php

namespace App\Core\General\Contracts\Events;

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
                return $event->user->id;
            },
            'actor.display_name' => function (self $event) {
                return $event->user->display_name;
            },
            'actor.email' => function (self $event) {
                return $event->user->email;
            },
            'actor.mobile' => function (self $event) {
                return $event->user->mobile;
            },
        ];
    }
}
