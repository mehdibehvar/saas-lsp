<?php

namespace App\Core\BPMS\TaskDispatcherService\Dispatchers;

use App\Core\BPMS\TaskDispatcherService\Contracts\Dispatcher;
use App\Core\BPMS\TaskDispatcherService\DateRange;

class MostIdleEmployeeCurrentMonth extends Dispatcher
{
    public function dispatch(): bool
    {
        $dateRange = new DateRange(
            verta()->startMonth()->toCarbon(),
            verta()->endMonth()->toCarbon()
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
