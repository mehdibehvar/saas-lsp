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
use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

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

    public static function getEvent($eventClassName): ?Event
    {
        return Event::query()
            ->where('event', '=', $eventClassName)
            ->first()
        ;
    }

    public static function eventIsValid(?Event $event): bool
    {
        return $event && class_exists($event->event);
    }

    public static function getEntity(BusinessEvent $businessEvent): ?Model
    {
        $varName = $businessEvent::entityVarName();

        return $businessEvent->{$varName} ?? null;
    }

    public static function getActor(BusinessEvent $businessEvent): ?User
    {
        return $businessEvent->user;
    }

    public static function validateEntityVarName(BusinessEvent $event): bool
    {
        $eventClass    = class_basename($event);
        $entityVarName = $event::entityVarName();
        if (!isset($event->{$entityVarName}) || !$event->{$entityVarName}) {
            // When the varName is invalid or null.
            Log::error(
                "The business events handler tried to handle event but failed because the varName is invalid. \n
                varName value is:{$entityVarName} on Event {$eventClass}",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            );

            return false;
        }

        return true;
    }
}
