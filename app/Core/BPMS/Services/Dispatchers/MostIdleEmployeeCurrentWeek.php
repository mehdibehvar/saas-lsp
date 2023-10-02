<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;

class MostIdleEmployeeCurrentWeek extends Dispatcher
{
    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleEmployee(
            verta()->startWeek()->toCarbon(),
            verta()->endWeek()->toCarbon()
        );
        if (!$mostIdleEmployee) {
            return false;
        }

        $this->referToEmployee(
            $mostIdleEmployee,
            $this->nextFollowUpDateRecognition($mostIdleEmployee->id)
        );

        return true;
    }
}
