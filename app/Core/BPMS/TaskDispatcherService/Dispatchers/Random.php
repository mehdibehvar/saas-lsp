<?php

namespace App\Core\BPMS\TaskDispatcherService\Dispatchers;

use App\Core\BPMS\TaskDispatcherService\Contracts\Dispatcher;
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

        return $this->referToFollower(
            $employee,
            $this->diagnosisOfTheNextFollowUpDate(
                $this->availableDateRange(),
                $employee->id
            )
        );
    }
}
