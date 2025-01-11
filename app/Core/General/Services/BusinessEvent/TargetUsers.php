<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Contracts\BaseCustomCollection;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class TargetUsers extends BaseCustomCollection
{
    public static function resolveTargetUsers(
        BusinessEvent $businessEvent,
        string $key
    ): Collection {
        $targetUserItem = self::findUserItem($businessEvent, $key);
        if (null === $targetUserItem) {
            $eventName = get_class($businessEvent);
            Log::error("Target user not found for the {$eventName} event.", [
                'key' => $key,
                'event' => $eventName,
            ]);

            return new Collection();
        }
        $callback = $targetUserItem->getCallback();

        try {
            $result = $callback($businessEvent);

            return $result instanceof Collection ? $result : new Collection([$result]);
        } catch (\Exception $exception){
            Log::error('Error resolving target users', [
                'key' => $key,
                'event' => get_class($businessEvent),
                'exception' => $exception,
                'trace' => $exception->getTraceAsString()
            ]);

            return new Collection();
        }
    }

    public static function findUserItem(
        BusinessEvent $businessEvent,
        string        $key
    ): ?TargetUserItem {
        if (empty($key)) {
            return null;
        }

        return self::getEventTargetUsers($businessEvent)
            ->get($key)
        ;
    }

    public static function getEventTargetUsers(BusinessEvent|Event|string $event): self
    {
        if (! EventFetcher::isValid($event)) {
            Log::error(
                "Invalid event class: `{$event}`",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            );

            return self::empty();
        }

        $event = $event instanceof Event ? $event->event : $event;

        return $event::targetUsers();
    }

    protected function setExpectedClass(): void
    {
        $this->expectedClass = TargetUserItem::class;
    }
}
