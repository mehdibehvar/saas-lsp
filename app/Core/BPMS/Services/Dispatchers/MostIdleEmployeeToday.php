<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;

class MostIdleEmployeeToday extends Dispatcher
{
    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleEmployee(
            now()->startOfDay(),
            now()->endOfDay()
        );
        $mostIdleEmployeeId = $mostIdleEmployee?->getKey();
        if (!$mostIdleEmployeeId) {
            return false;
        }

        $this->referToEmployee(
            $mostIdleEmployee,
            $this->nextFollowUpDateRecognition($mostIdleEmployee->id)
        );

        return true;
    }

}
