<?php

namespace App\Modules\Gamification\Providers;

use App\Core\Platform\Event\Entities\Event;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Modules\Gamification\Gift\Listeners\GiftAssignment;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use App\Modules\Gamification\Badge\Listeners\BadgeAssignment;
use App\Modules\Gamification\Unit\Listeners\UnitAssignment;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;
use Illuminate\Support\Facades\Cache;

class GamificationEventServiceProvider extends EventServiceProvider
{
    public function listens()
    {
        try {
            $events = Cache::remember('gamification-business-events', 60 * 60 * 24 * 365, function () {
                return Event::query()
                    ->where('event', '!=', UnitAssignedToTheUser::class)
                    ->where('interface', '=', BusinessEvent::class)
                    ->pluck('event')
                    ->toArray();
            });
        } catch (Exception|QueryException $e) {
            $events = [];
        }

        $listen = [];
        foreach ($events as $event) {
            $listen[$event] = [UnitAssignment::class, GiftAssignment::class];
        }

        return array_merge($listen, [UnitAssignedToTheUser::class => [BadgeAssignment::class, GiftAssignment::class, UnitAssignment::class]]);
    }
}
