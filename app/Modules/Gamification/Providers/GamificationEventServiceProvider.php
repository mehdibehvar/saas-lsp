<?php

namespace App\Modules\Gamification\Providers;

use App\Core\Platform\Event\Entities\Event;
use App\Modules\Gamification\Gift\Listeners\GiftAssignment;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use App\Modules\Gamification\Badge\Listeners\BadgeAssignment;
use App\Modules\Gamification\Unit\Listeners\UnitAssignment;
use App\Services\EventsMapService;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class GamificationEventServiceProvider extends EventServiceProvider
{
    public function listens()
    {
        $listen = [];
        $events = $this->removeEvent(
            EventsMapService::getInstance()->getEvents(),
            UnitAssignedToTheUser::class
        );
        if (is_array($events) && !empty($events)) {
            foreach ($events as $event) {
//                $listen[$event] = [UnitAssignment::class, GiftAssignment::class];
            }
        }

        return array_merge($listen, [UnitAssignedToTheUser::class => [BadgeAssignment::class, GiftAssignment::class, UnitAssignment::class]]);
    }

    public function removeEvent(array $events, string $event)
    {
        $key = array_search($event, $events);
        if ($key === false) {
            return;
        }
        unset($events[$key]);

        return $events;
    }
}
