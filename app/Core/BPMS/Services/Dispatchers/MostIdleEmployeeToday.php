<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;

class MostIdleEmployeeToday extends Dispatcher
{
    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleEmployee([now()->startOfDay(), now()->endOfDay()]);
        $mostIdleEmployeeId = $mostIdleEmployee?->getKey();
        if (!$mostIdleEmployeeId) {
            return false;
        }
        $availableDateRange = $this->availableDateRange();
        $availableHours = $this->availableHours($availableDateRange);
        $mostIdleEmployeeHourMap = $this->employeeHourMap($mostIdleEmployeeId, $availableDateRange);
        $hour = $this->getEmployeeMostIdleHour($mostIdleEmployeeHourMap, $availableHours);

        $this->referToEmployee($mostIdleEmployee, now()->setHour($hour)->startOfHour());

        return true;
    }

}
