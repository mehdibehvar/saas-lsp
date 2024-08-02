<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Services\DistributionTask;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DateRangeFinder;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\MostIdleTimeFinder;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\MostIdleOwnerFinder;

class ManualDispatcher
{
    public function __construct(
        private readonly UpdateTaskOwner $updateTaskOwner,
        private readonly MostIdleOwnerFinder $ownerFinder,
    ) {
    }

    public function dispatch(
        Task $task,
        DateRange $dateRange,
        array $availableOwnerIds
    ): void {
        $owner      = $this->ownerFinder->find($dateRange, $availableOwnerIds);
        $plan       = $task->workflow->distribution_plan;
        $timeFinder = resolve(MostIdleTimeFinder::class, [
            'dateRangeSelector' => resolve(DateRangeFinder::class, [
                'distributionPlan' => $plan,
            ]),
            'maxHourlyTask' => $plan['max_hourly_task'] ?? 0,
        ]);
        $nextFollowupDate = $timeFinder->find($owner, $dateRange);

        $this->updateTaskOwner->update($task, $owner, $nextFollowupDate);
    }
}
