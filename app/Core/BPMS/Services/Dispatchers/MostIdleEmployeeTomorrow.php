<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;

class MostIdleEmployeeTomorrow extends Dispatcher
{
    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleEmployee([now()->startOfDay(), now()->addDay()->endOfDay()]);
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
