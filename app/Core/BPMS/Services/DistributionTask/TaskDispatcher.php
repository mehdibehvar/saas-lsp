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

namespace App\Core\BPMS\Services\DistributionTask;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelector;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelector;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;

class TaskDispatcher
{
    public function __construct(
        private readonly OwnerSelector    $ownerSelector,
        private readonly DatetimeSelector $followupDateSelector,
        private readonly UpdateTaskOwner  $updateTaskOwner,
    ) {
    }

    public function dispatch(Task $task): void
    {
        if (! $this->existsDistributionPlan($task)) {
            throw new \RuntimeException(
                trans('bpms::dispatcher.distribution_plan_not_exists')
            );
        }

        if ($this->isDistributionPlanManual($task)) {
            $task->owner_id = null;
            $task->next_followup_date = null;
            $task->save();

            return;
        }

        $owner = $this->ownerSelector->select($task);
        $nextFollowupDate = $this->followupDateSelector->select($task, $owner);

        $this->updateTaskOwner->update($task, $owner, $nextFollowupDate);
    }

    private function existsDistributionPlan(Task $task): bool
    {
        $plan = $task->workflow->distribution_plan;

        if (empty($plan) || ! \is_array($plan)) {
            return false;
        }

        if (null === ($plan['owner_selector'] ?? null)) {
            return false;
        }

        if ($plan['owner_selector'] === OwnerSelectorMap::Manual->value) {
            return true;
        }

        return ($plan['datetime_selector'] ?? null) === null
            && ($plan['hours'] ?? null) !== null
            && ($plan['owner_candidates'] ?? null) !== null;
    }

    private function isDistributionPlanManual(Task $task): bool
    {
        return OwnerSelectorMap::Manual->value === $task->workflow->distribution_plan['owner_selector'];
    }
}
