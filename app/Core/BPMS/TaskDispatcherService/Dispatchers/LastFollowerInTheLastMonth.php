<?php

namespace App\Core\BPMS\TaskDispatcherService\Dispatchers;

use App\Core\BPMS\TaskDispatcherService\Contracts\Dispatcher;
use App\Core\BPMS\TaskDispatcherService\DateRange;

class LastFollowerInTheLastMonth extends Dispatcher
{
    public function dispatch(): bool
    {
        $lastFollower = $this->findLastFollower(
            new DateRange(now()->subMonth()->startOfDay(), now()->endOfDay())
        );
        if (is_null($lastFollower)) {
            return false;
        }

        return $this->referToFollower(
            $lastFollower,
            $this->diagnosisOfTheNextFollowUpDate(
                $this->availableDateRange(),
                $lastFollower->id
            )
        );
    }
}
