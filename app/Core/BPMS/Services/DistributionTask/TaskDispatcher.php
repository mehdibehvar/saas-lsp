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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelector;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelector;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\BPMS\Services\OwnerFinder\MainOwnerFinder;
use App\Core\BPMS\Utilities\UserIdentifier;
use App\Core\User\Entities\User;

class TaskDispatcher
{
    public function __construct(
        private readonly OwnerSelector $ownerSelector,
        private readonly DatetimeSelector $followupDateSelector,
        private readonly UpdateTaskOwner $updateTaskOwner,
        private readonly MainOwnerFinder $mainOwnerFinder,
    ) {
    }

    public function dispatch(Task $task): void
    {
        if (!$this->existsDistributionPlan($task)) {
            throw DispatchException::planDoesNotExists();
        }

        if ($this->isDistributionPlanManual($task)) {
            $task->owner_id           = null;
            $task->next_followup_date = null;
            $task->save();

            return;
        }

        $owner = $this->findOwner($task);
        if (null === $owner) {
            return;
        }
        $nextFollowupDate = $this->followupDateSelector->select($task, $owner);

        $this->updateTaskOwner->update($task, $owner, $nextFollowupDate);
    }

    private function isDistributionPlanManual(Task $task): bool
    {
        return OwnerSelectorMap::Manual->value === $task->workflow->distribution_plan['owner_selector'];
    }

    private function findOwner(Task $task): ?User
    {
        if (!$task->workflow->fix_call_conflict) {
            return $this->ownerSelector->select($task);
        }
        $userIdentifiers = UserIdentifier::fromTask($task);
        $owner           = $this->mainOwnerFinder->findOwner($userIdentifiers);

        return $owner ?? $this->ownerSelector->select($task);
    }

    private function existsDistributionPlan(Task $task): bool
    {
        $plan = $task->workflow->distribution_plan;

        if ($this->isInvalidPlan($plan)) {
            return false;
        }

        if ($this->isManualSelector($plan)) {
            return true;
        }

        return $this->hasValidDatetimeSelector($plan, $task);
    }

    private function isInvalidPlan(?array $plan): bool
    {
        return empty($plan) || !\is_array($plan) || !isset($plan['owner_selector']);
    }

    private function isManualSelector(array $plan): bool
    {
        return $plan['owner_selector'] === OwnerSelectorMap::Manual->value;
    }

    private function hasValidDatetimeSelector(array $plan, Task $task): bool
    {
        return isset($plan['datetime_selector'], $plan['hours'])
            && !$task->workflow->ownerCandidates->isEmpty();
    }
}
