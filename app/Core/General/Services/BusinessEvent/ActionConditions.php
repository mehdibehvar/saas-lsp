<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Contracts\BaseCustomCollection;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ActionConditions extends BaseCustomCollection
{
    public static function getEventConditions(BusinessEvent|Event|string $event): ActionConditions
    {
        if (! EventFetcher::isValid($event)) {
            Log::error(
                "Invalid event class: `{$event}`",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            );

            return self::empty();
        }

        $event = $event instanceof Event ? $event->event : $event;

        return $event::actionConditions();
    }

    public static function getEventProperties(
        BusinessEvent|Event|string $event,
        Request $request
    ): array {
        $properties = [];
        $conditions = self::getEventConditions($event);

        foreach ($conditions as $key => $condition) {
            $value = $request->get($key);
            if (null !== $value) {
                $properties[$key] = $value;
            }
        }

        return $properties;
    }

    public static function checkEventConditions(
        BusinessEvent $businessEvent,
        ?array $properties
    ): bool {
        if (empty($properties)) {
            return true;
        }

        foreach (self::getEventConditions($businessEvent) as $key => $condition) {
            if (!self::checkCondition($businessEvent, $key, $condition, $properties)) {
                return false;
            }
        }

        return true;
    }

    private static function checkCondition(
        BusinessEvent   $businessEvent,
        string          $key,
        ActionCondition $condition,
        array           $properties
    ): bool {
        $callback = $condition->getCallback();
        // if not exists condition or invalid condition
        if (!isset($properties[$key]) || !\is_callable($callback)) {
            return true;
        }

        if ($callback($businessEvent, $properties)) {
            return true;
        }

        return false;
    }

    protected function setExpectedClass(): void
    {
        $this->expectedClass = ActionCondition::class;
    }
}
