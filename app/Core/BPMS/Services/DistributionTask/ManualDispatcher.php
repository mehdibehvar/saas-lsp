<?php

namespace App\Core\BPMS\Services\DistributionTask;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DateRangeFinder;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\MostIdleTimeFinder;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\MostIdleOwnerFinder;

class ManualDispatcher
{
    public function __construct(
        private readonly UpdateTaskOwner  $updateTaskOwner,
        private readonly MostIdleOwnerFinder $ownerFinder,
    ) {
    }

    public function dispatch(
        Task $task,
        DateRange $dateRange,
        array $availableOwnerIds
    ): void {
        $owner = $this->ownerFinder->find($dateRange, $availableOwnerIds);
        $plan = $task->workflow->distribution_plan;
        $timeFinder = resolve(MostIdleTimeFinder::class, [
            'dateRangeSelector' => resolve(DateRangeFinder::class, ['distributionPlan' => $plan]),
            'maxHourlyTask' => $plan['max_hourly_task'] ?? 0,
        ]);
        $nextFollowupDate = $timeFinder->find($owner, $dateRange);

        $this->updateTaskOwner->update($task, $owner, $nextFollowupDate);
    }
}
