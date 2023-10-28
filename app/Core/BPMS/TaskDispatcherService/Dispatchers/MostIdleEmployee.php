<?php

namespace App\Core\BPMS\TaskDispatcherService\Dispatchers;

use App\Core\BPMS\TaskDispatcherService\Contracts\Dispatcher;

class MostIdleEmployee extends Dispatcher
{
    public function dispatch(): bool
    {
        $dateRange = $this->availableDateRange();
        $mostIdleEmployee = $this->findMostIdleFollower($dateRange);
        if (!$mostIdleEmployee) {
            return false;
        }

        return $this->referToFollower(
            $mostIdleEmployee,
            $this->diagnosisOfTheNextFollowUpDate($dateRange, $mostIdleEmployee->id)
        );
    }

}
