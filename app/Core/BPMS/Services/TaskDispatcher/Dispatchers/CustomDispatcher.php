<?php

namespace App\Core\BPMS\Services\TaskDispatcher\Dispatchers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\TaskDispatcher\Contracts\Dispatcher;
use Carbon\Carbon;

class CustomDispatcher extends Dispatcher
{
    public function __construct(
        protected Task   $task,
        protected array  $distributionPlan,
        protected Carbon $distributionAt,
        protected array  $availableOwnerIds,
    ) {
        parent::__construct($task, $distributionPlan);
    }

    public function dispatch(): bool
    {
        $dateRange = $this->availableDateRange($this->distributionAt);
        $mostIdleEmployee = $this->findMostIdleFollower($dateRange, $this->availableOwnerIds);
        if (!$mostIdleEmployee) {
            return false;
        }

        return $this->referToFollower(
            $mostIdleEmployee,
            $this->diagnosisOfTheNextFollowUpDate($dateRange, $mostIdleEmployee->id)
        );
    }
}
