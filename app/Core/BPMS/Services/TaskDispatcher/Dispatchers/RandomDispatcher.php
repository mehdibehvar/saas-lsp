<?php

namespace App\Core\BPMS\Services\TaskDispatcher\Dispatchers;

use App\Core\BPMS\Services\TaskDispatcher\Contracts\Dispatcher;
use App\Core\User\Entities\User;
use Illuminate\Support\Arr;

class RandomDispatcher extends Dispatcher
{
    public function dispatch(): bool
    {
        /** @var User $employee */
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
