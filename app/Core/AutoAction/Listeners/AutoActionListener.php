<?php

namespace App\Core\AutoAction\Listeners;

use App\Core\AutoAction\Entities\AutoAction;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventUtility;
use Illuminate\Foundation\Bus\Dispatchable;

class AutoActionListener
{
    use Dispatchable;

    public function handle(BusinessEvent $event)
    {
        $currentEvent = EventUtility::getEvent(get_class($event));
        if (!$currentEvent) {
            return;
        }

        $autoActions = AutoAction::query()
            ->where('event_id', '=', $currentEvent->id)
            ->get();
        if ($autoActions->isEmpty()) {
            return;
        }

        /** @var AutoAction $autoAction*/
        foreach ($autoActions as $autoAction) {
            if (!ActionConditions::checkEventConditions($event, $autoAction->condition)) {
                continue;
            }

            $map = config('autoAction.map', []);
            $targetActions = $autoAction->target_actions;
            foreach ($targetActions as $action) {
                $actionClass = $map[$action]['namespace'] ?? null;
                if(!$actionClass) {
                    continue;
                }
                (new $actionClass)->handle($event, $autoAction->entity);
            }
        }
    }
}
