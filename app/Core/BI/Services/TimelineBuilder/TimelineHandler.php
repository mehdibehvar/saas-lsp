<?php

namespace App\Core\BI\Services\TimelineBuilder;

use App\Core\BI\Events\TimelineEvent;
use App\Core\BI\Services\Types\Timeline;
use App\Core\General\Contracts\Events\BroadcastEvent;

class TimelineHandler
{
    public function process(BroadcastEvent $event): void
    {
        $className = str($event->entityVarName())->studly()->append('TimelineGenerator')->value();
        $methodName = $event->eventtype()->value;

        $class = "App\\Core\\BI\\Services\\TimelineBuilder\\Generators\\$className";
        if (class_exists($class) && method_exists($class, $methodName)) {
            $timeline = call_user_func_array([new $class, $methodName], [(new Timeline()), ...$event->broadcastData()]);

            if (!empty($timeline->getOptions())) {
                event(new TimelineEvent($timeline));
            }
        }
    }
}