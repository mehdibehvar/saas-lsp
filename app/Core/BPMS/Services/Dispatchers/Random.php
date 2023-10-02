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

        $this->referToEmployee(
            $employee,
            $this->nextFollowUpDateRecognition($employee->id)
        );

        return true;
    }
}
