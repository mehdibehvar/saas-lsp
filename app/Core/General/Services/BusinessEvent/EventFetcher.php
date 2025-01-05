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
use Illuminate\Support\Facades\Log;

class EventFetcher
{
    public static function fetchByInterface(string $interface): array
    {
        if (!interface_exists($interface)) {
            throw new \InvalidArgumentException(
                "Interface {$interface} does not exist"
            );
        }

        return Event::query()
            ->where('interface', '=', $interface)
            ->pluck('name_fa', 'id')
            ->toArray()
        ;
    }

    public static function fetchByClass(string|BusinessEvent $businessEvent): Event
    {
        if (is_string($businessEvent) && ! class_exists($businessEvent)) {
            throw new \InvalidArgumentException(
                "Business Event class {$businessEvent} does not exist"
            );
        }

        $businessEventClass = $businessEvent instanceof BusinessEvent
            ? get_class($businessEvent)
            : $businessEvent;
        $event = Event::query()
            ->where('event', '=', $businessEventClass)
            ->first()
        ;

        if (null === $event) {
            $eventName = class_basename($businessEventClass);
            throw new \RuntimeException("The `{$eventName}` event does not exists.");
        }

        return $event;
    }

    public static function isValid(BusinessEvent|Event|string|null $event): bool
    {
        if (empty($event)) {
            return false;
        }

        if ($event instanceof BusinessEvent) {
            return true;
        }

        if ($event instanceof Event) {
            $event = $event->event;
        }

        try {
            return class_exists($event)
                && is_subclass_of($event, BusinessEvent::class);
        }catch (\Throwable $exception) {
            Log::error("The Business Event class was invalid", [
                'event' => $event,
                'exception' => $exception,
                'trace' => $exception->getTraceAsString()
            ]);

            return false;
        }
    }

}
