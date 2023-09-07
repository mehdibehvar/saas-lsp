<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;
use App\Core\User\Entities\User;

class MostIdleEmployeeCurrentMonth extends Dispatcher
{
    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleEmployee([now()->startOfMonth(), now()->addDay()->endOfMonth()]);
        if (!$mostIdleEmployee) {
            return false;
        }
        $availableDateRange = $this->availableDateRange();
        $availableHours = $this->availableHours($availableDateRange);
        $mostIdleEmployeeHourMap = $this->employeeHourMap($mostIdleEmployee->id, $availableDateRange);
        $hour = $this->getEmployeeMostIdleHour($mostIdleEmployeeHourMap, $availableHours);

        $this->referToEmployee($mostIdleEmployee, now()->setHour($hour)->startOfHour());

        return true;
    }
}
