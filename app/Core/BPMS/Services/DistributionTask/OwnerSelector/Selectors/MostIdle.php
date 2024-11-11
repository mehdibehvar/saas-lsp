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

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\Contracts\BaseOwnerSelector;
use App\Core\BPMS\Services\DistributionTask\Contracts\OwnerSelectorStrategy;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\JustOwnerCandidates;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\WithDelayedTaskCount;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\WithDoingTaskCount;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;

class MostIdle extends BaseOwnerSelector implements OwnerSelectorStrategy
{
    public function __construct(
        private readonly UserRepository $ownerRepository
    ) {
    }

    public function select(Task $task, array $ownerCandidates = []): ?User
    {
        return $this->find(
            DateRange::today(),
            $this->getAvailableOwners($task, $ownerCandidates)
        );
    }

    private function find(DateRange $dateRange, array $availableOwnerIds): ?User
    {
        $owners = $this->ownerRepository
            ->newQuery()
            ->pushCriteria(new JustOwnerCandidates($availableOwnerIds))
            ->pushCriteria(resolve(WithDoingTaskCount::class, compact('dateRange')))
            ->pushCriteria(resolve(WithDelayedTaskCount::class))
            ->get(['id', 'display_name'])
        ;

        if ($owners->isEmpty()) {
            return null;
        }

        $owners->each(static function ($owner): void {
            // Applying the penalty factor for delayed tasks.
            $delayedTaskPenalty           = $owner->delayed_tasks_count * setting('delayed_task_penalty_factor', 2);
            $owner->count_tasks_to_follow = $delayedTaskPenalty + $owner->incoming_tasks_count;
        });

        return $owners
            ->sortBy('count_tasks_to_follow')
            ->first()
        ;
    }
}
