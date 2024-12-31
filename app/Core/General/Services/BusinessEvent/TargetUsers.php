<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class TargetUsers implements AvailableUsersContract
{
    private Collection $targetUsers;

    public function __construct()
    {
        $this->targetUsers = new Collection();
    }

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
        $targetUsers = $businessEvent->targetUsers()->getTargetUsers();

        return $targetUsers->get($key);
    }

    public static function getEventTargetUsers(BusinessEvent|Event|string $event): Collection
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'targetUsers')) {
            return [];
        }

        return $event::targetUsers()->getTargetUsers();
    }

    public function addTargetUserItem(string $key, TargetUserItem $availableUser): self
    {
        $this->targetUsers->put($key, $availableUser);

        return $this;
    }

    public function getTargetUsers(): Collection
    {
        return $this->targetUsers;
    }
}
