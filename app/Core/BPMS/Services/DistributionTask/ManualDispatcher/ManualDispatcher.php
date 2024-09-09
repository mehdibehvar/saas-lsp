<?php

declare(strict_types=1);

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

namespace App\Core\BPMS\Services\DistributionTask\ManualDispatcher;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DateRangeFinder;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\MostIdleTimeFinder;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\MostIdleOwnerFinder;
use App\Core\BPMS\Services\DistributionTask\UpdateTaskOwner;
use App\Core\BPMS\Services\OwnerFinder\MainOwnerFinder;
use App\Core\BPMS\Utilities\UserIdentifier;
use App\Core\User\Entities\User;

class ManualDispatcher
{
    public function __construct(
        private readonly UpdateTaskOwner     $updateTaskOwner,
        private readonly MostIdleOwnerFinder $mostIdleOwnerFinder,
        private readonly MainOwnerFinder     $mainOwnerFinder,
        private readonly TaskRepository      $taskRepository,
    ) {
    }

    public function dispatch(
        Task      $task,
        DateRange $dateRange,
        array     $availableOwnerIds
    ): void {
        $owner      = $this->findOwner($task, $dateRange, $availableOwnerIds);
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

    public function bulkDispatch(BulkDispatchDTO $bulkDispatchData): BulkDispatchResponse
    {
        $distributedTC = 0;
        $chosenOwners  = [];

        $this->taskRepository
            ->whereIn('id', $bulkDispatchData->taskIds)
            ->chunk(
                25,
                function ($tasks) use (&$distributedTC, &$chosenOwners, $bulkDispatchData) {
                    foreach ($tasks as $task) {
                        $this->dispatch(
                            $task,
                            $bulkDispatchData->dateRange,
                            $bulkDispatchData->owners
                        );
                        if (null === $task->owner_id) {
                            continue;
                        }
                        ++$distributedTC;
                        if (!\in_array($task->owner_id, $chosenOwners, true)) {
                            $chosenOwners[] = $task->owner_id;
                        }
                    }
                }
            )
        ;

        return new BulkDispatchResponse($distributedTC, $chosenOwners);
    }

    private function findOwner(
        Task      $task,
        DateRange $dateRange,
        array     $availableOwnerIds
    ): User {
        if (! $task->workflow->fix_call_conflict) {
            return $this->mostIdleOwnerFinder->find($dateRange, $availableOwnerIds);
        }
        $userIdentifiers = UserIdentifier::fromTask($task);
        $owner = $this->mainOwnerFinder->findOwner($userIdentifiers);

        return $owner ?? $this->mostIdleOwnerFinder->find($dateRange, $availableOwnerIds);
    }
}
