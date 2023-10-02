<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;

class MostIdleEmployeeCurrentMonth extends Dispatcher
{
    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleEmployee(
            verta()->startMonth()->toCarbon(),
            verta()->endMonth()->toCarbon()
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
