<?php

namespace App\Core\Notify\Tests;

use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Contracts\Events\Dispatcher;

class EventDispatcher
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly ParameterResolver $parameterResolver,
    ) {
    }

    /**
     * @throws \ReflectionException
     * @throws \Random\RandomException
     */
    public function dispatch(string $eventClass): void
    {
        $this->checkEvent($eventClass);
        $reflection = new \ReflectionClass($eventClass);
        $parameters = $this->parameterResolver->resolve($reflection);
        $event = $reflection->newInstanceArgs($parameters);
        $this->dispatcher->dispatch($event);
    }

    private function checkEvent(string $eventClass): void
    {
        if (! class_exists($eventClass)) {
            throw new \InvalidArgumentException("Event `{$eventClass}` does not exist");
        }

        if (! is_subclass_of($eventClass, BusinessEvent::class)) {
            $interface = class_basename(BusinessEvent::class);
            throw new \InvalidArgumentException(
                "Event `{$eventClass}` does not implement `{$interface}`"
            );
        }
    }
}
