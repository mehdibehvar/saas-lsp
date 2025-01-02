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
            return new Collection();
        }
        $callback = $targetUserItem->callback;

        try {
            $result = $callback($businessEvent);

            return $result instanceof Collection ? $result : new Collection([$result]);
        } catch (\Exception $exception){
            Log::error($exception->getMessage(), compact('exception'));

            return new Collection();
        }
    }

    public static function findUserItem(BusinessEvent $businessEvent, string $key): ?TargetUserItem
    {
        return self::getEventTargetUsers($businessEvent)
            ->get($key)
        ;
    }

    public static function getEventTargetUsers(BusinessEvent|Event|string $event): Collection
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'targetUsers')) {
            $eventName = class_basename($event);
            throw new \RuntimeException(
                "The `targetUsers` method does not exist for the event `{$eventName}`"
            );
        }

        return $event::targetUsers();
    }

    protected function setExpectedClass(): void
    {
        $this->expectedClass = TargetUserItem::class;
    }
}
