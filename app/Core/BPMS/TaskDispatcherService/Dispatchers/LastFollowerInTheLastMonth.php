<?php

namespace App\Core\BPMS\TaskDispatcherService\Dispatchers;

use App\Core\BPMS\TaskDispatcherService\Contracts\Dispatcher;
use App\Core\BPMS\TaskDispatcherService\DateRange;

class LastFollowerInTheLastMonth extends Dispatcher
{
    public function dispatch(): bool
    {
        $lastFollower = $this->findLastFollower(
            new DateRange(now()->startOfDay(), now()->subMonth()->endOfDay())
        );
        if (is_null($lastFollower) || is_null($lastFollower->task?->owner)) {
            return false;
        }

        return $this->referToFollower(
            $lastFollower->task->owner,
            $this->diagnosisOfTheNextFollowUpDate(
                $this->availableDateRange(),
                $lastFollower->task->owner->id
            )
        );
    }
}
