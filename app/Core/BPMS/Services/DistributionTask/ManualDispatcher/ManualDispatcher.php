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

use App\Core\BPMS\Criteria\WaitingForDistribution;
use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DateRangeFinder;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\MostIdleTimeFinder;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\Random;
use App\Core\BPMS\Services\DistributionTask\UpdateTaskOwner;
use App\Core\BPMS\Services\OwnerFinder\MainOwnerFinder;
use App\Core\BPMS\Utilities\UserIdentifier;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Log;

class ManualDispatcher
{
    public function __construct(
        private readonly UpdateTaskOwner        $updateTaskOwner,
        private readonly Random                 $randomFinder,
        private readonly MainOwnerFinder        $mainOwnerFinder,
        private readonly TaskRepository         $taskRepository,
        private readonly ManualDispatchResponse $response,
    ) {
    }

    public function bulkDispatch(BulkDispatchDTO $bulkDispatchData): ManualDispatchResponse
    {
        $this->taskRepository
            ->whereIn('id', $bulkDispatchData->taskIds)
            ->pushCriteria(new WaitingForDistribution($bulkDispatchData->workflow->id))
            ->chunk(
                25,
                function ($tasks) use ($bulkDispatchData) {
                    /** @var Task $task */
                    foreach ($tasks as $task) {
                        $this->dispatch(
                            $task,
                            $bulkDispatchData->dateRange,
                            $bulkDispatchData->owners,
                        );
                        if ($bulkDispatchData->pinned) {
                            $task->pinned = true;
                            $task->save();
                        }
                    }
                }
            );

        return $this->response;
    }

    private function dispatch(
        Task      $task,
        DateRange $dateRange,
        array     $availableOwnerIds
    ): void {
        [$owner, $isMainOwner] = $this->findOwner($task, $availableOwnerIds);
        if (null === $owner) {
            return;
        }
        $plan = $task->workflow->distribution_plan;
        $timeFinder = resolve(MostIdleTimeFinder::class, [
            'dateRangeSelector' => resolve(DateRangeFinder::class, [
                'distributionPlan' => $plan,
            ]),
            'maxHourlyTask' => $plan['max_hourly_task'] ?? 0,
        ]);
        $nextFollowupDate = $timeFinder->find($owner, $dateRange);

        $this->updateTaskOwner->update($task, $owner, $nextFollowupDate);
        if ($isMainOwner) {
            $this->updateCallConflictState($owner);
            return;
        }
        $this->updateAlgorithmState($owner);
    }

    private function findOwner(
        Task      $task,
        array     $availableOwnerIds
    ): array {
        $owner = $this->findMainOwner($task);
        if (null !== $owner) {
            return [$owner, true];
        }

        return [
            $this->randomFinder->select($task, $availableOwnerIds),
            false,
        ];
    }

    private function findMainOwner(Task $task): ?User
    {
        if (! $task->workflow->fix_call_conflict) {
            return null;
        }

        return $this->mainOwnerFinder->findOwner(
            UserIdentifier::fromTask($task)
        );
    }

    private function updateAlgorithmState(User $owner): void
    {
        $this->response->algorithmOwners[] = $owner->id;
        $this->response->algorithmOwners = array_unique($this->response->algorithmOwners);
        ++$this->response->algorithmDistributedCount;
    }

    private function updateCallConflictState(User $owner): void
    {
        $this->response->callConflictOwners[] = $owner->id;
        $this->response->callConflictOwners = array_unique($this->response->callConflictOwners);
        ++$this->response->callConflictDistributedCount;
    }
}
