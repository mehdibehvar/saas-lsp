<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;
use App\Core\User\Entities\User;
use Illuminate\Support\Arr;

class Random extends Dispatcher
{
    public function dispatch(): bool
    {
        /* @var User $employee */
        $employee = User::query()
            ->select(['id', 'display_name'])
            ->where('id', Arr::random($this->distributionPlan['owner_candidates']))
            ->first();
        if (!$employee) {
            return false;
        }
        $availableDateRange = $this->availableDateRange();
        $availableHours = $this->availableHours($availableDateRange);
        $employeeHourMap = $this->employeeHourMap($employee->id, $availableDateRange);
        $hour = $this->getEmployeeMostIdleHour($employeeHourMap, $availableHours);

        $this->referToEmployee($employee, now()->setHour($hour)->startOfHour());

        return true;
    }
}
