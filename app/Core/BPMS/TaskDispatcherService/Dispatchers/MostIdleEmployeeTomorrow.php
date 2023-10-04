<?php

namespace App\Core\BPMS\TaskDispatcherService\Dispatchers;

use App\Core\BPMS\TaskDispatcherService\Contracts\Dispatcher;
use App\Core\BPMS\TaskDispatcherService\DateRange;

class MostIdleEmployeeTomorrow extends Dispatcher
{
    public function dispatch(): bool
    {
        $dateRange = new DateRange(
            now()->startOfDay(),
            now()->addDay()->endOfDay()
        );
        $mostIdleEmployee = $this->findMostIdleEmployee($dateRange);
        if (!$mostIdleEmployee) {
            return false;
        }

        return $this->referToEmployee(
            $mostIdleEmployee,
            $this->nextFollowUpDateRecognition($mostIdleEmployee->id)
        );
    }
}
