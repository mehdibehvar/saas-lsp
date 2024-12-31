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

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class EventUtility
{
    public static function getEvents($interface): array
    {
        return Event::query()
            ->where('interface', '=', $interface)
            ->pluck('name_fa', 'id')
            ->toArray()
        ;
    }

    public static function getEvent(string|BusinessEvent $businessEvent): Event
    {
        $businessEventClass = $businessEvent instanceof BusinessEvent
            ? get_class($businessEvent)
            : $businessEvent;
        $event = Event::query()
            ->where('event', '=', $businessEventClass)
            ->first()
        ;

        if (null === $event) {
            $eventName = class_basename($businessEventClass);
            throw new \RuntimeException("The `{$eventName}` does not exists.");
        }

        return $event;
    }

    public static function eventIsValid(?Event $event): bool
    {
        return $event
            && class_exists($event->event)
            && is_subclass_of($event->event, BusinessEvent::class);
    }

    public static function getEntity(BusinessEvent $businessEvent): Model
    {
        $varName = $businessEvent::entityVarName();
        $model = $businessEvent->{$varName} ?? null;

        if (null === $model) {
            $eventName = class_basename($businessEvent);
            throw new \InvalidArgumentException(
                "The `{$eventName}` event lacks a primary entity variable. \n
                varName is:{$varName}"
            );
        }

        return $model;
    }

    public static function getActor(BusinessEvent $businessEvent): ?User
    {
        return $businessEvent->user ?? null;
    }
}
