<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;

class MostIdleEmployeeTomorrow extends Dispatcher
{
    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleEmployee(
            now()->startOfDay(),
            now()->addDay()->endOfDay()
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
