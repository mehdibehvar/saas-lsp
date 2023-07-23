<?php

namespace App\Core\AutoAction\Listeners;

use App\Core\AutoAction\Entities\AutoAction;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Foundation\Bus\Dispatchable;

class AutoActionListener
{
    use Dispatchable;

    public function handle(BusinessEvent $event)
    {
        $currentEvent = BusinessEventUtil::getEvent(get_class($event));
        if (!$currentEvent) {
            return;
        }

        $autoActions = AutoAction::query()
            ->where('event_id', '=', $currentEvent->id)
            ->get();
        if ($autoActions->count() == 0) {
            return;
        }

        foreach ($autoActions as $autoAction) {

        }
    }
}
