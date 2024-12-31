<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ActionConditions implements ConditionsContract
{
    private readonly Collection $conditions;

    private ?FallbackAction $fallbackAction = null;

    public function __construct()
    {
        $this->conditions = new Collection();
    }

    public static function getEventConditions(BusinessEvent|Event|string $event): Collection
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'actionConditions')) {
            return [];
        }

        return $event::actionConditions()->getActionConditions();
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

    public static function getEventFallbackAction(BusinessEvent|Event|string $event): ?FallbackAction
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'actionConditions')) {
            return null;
        }

        return $event::actionConditions()->getFallbackAction();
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
        $callback = $condition->callback;
        // if not exists condition or invalid condition
        if (!isset($properties[$key]) || !\is_callable($callback)) {
            return true;
        }

        if ($callback($businessEvent, $properties)) {
            return true;
        }

        return false;
    }

    public function addActionCondition(string $key, ActionCondition $condition): self
    {
        $this->conditions->put($key, $condition);

        return $this;
    }

    public function setFallbackAction(FallbackAction $fallbackAction): self
    {
        $this->fallbackAction = $fallbackAction;

        return $this;
    }

    public function getActionConditions(): Collection
    {
        return $this->conditions;
    }

    public function getFallbackAction(): ?FallbackAction
    {
        return $this->fallbackAction;
    }
}
