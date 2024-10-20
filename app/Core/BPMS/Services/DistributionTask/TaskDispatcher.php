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
use App\Core\BPMS\Services\TaskOwnerUpdater\UpdateTaskOwner;
use App\Core\BPMS\Services\TaskOwnerUpdater\UpdateTaskOwnerDTO;
use App\Core\BPMS\Utilities\DedicatedOwner;
use App\Core\BPMS\Utilities\PreferredTimeToCall;
use App\Core\BPMS\Utilities\UserIdentifier;
use App\Core\Notify\Utilities\WorkflowDistributionPlan;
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
        if (!WorkflowDistributionPlan::isValid($task->workflow)) {
            throw DispatchException::planDoesNotExists();
        }

        if ($this->isDistributionPlanManual($task)) {
            $task->owner_id           = null;
            $task->next_followup_date = null;
            $task->save();

            return;
        }

        $owner            = $this->findOwner($task);
        $nextFollowupDate = $this->followupDateSelector->select($task, $owner);

        $this->updateTaskOwner->update(
            new UpdateTaskOwnerDTO(
                task            : $task,
                owner           : $owner,
                description     : $this->getFollowupDescription($task, $owner),
                nextFollowupDate: $nextFollowupDate
            )
        );
    }

    private function getFollowupDescription(Task $task, User $owner): string
    {
        $preferredMessage = PreferredTimeToCall::getMessage($task);
        $defaultMessage   = trans(
            'bpms::dispatcher.dispatched',
            [
                'dispatcher' => 'سیستم توزیع',
                'owner'      => $owner->full_name,
            ]
        );

        return $preferredMessage . ' ' . $defaultMessage;
    }

    private function isDistributionPlanManual(Task $task): bool
    {
        return OwnerSelectorMap::Manual->value === $task->workflow->distribution_plan['owner_selector'];
    }

    private function findOwner(Task $task): ?User
    {
        if ($task->workflow->fix_call_conflict) {
            $owner = $this->mainOwnerFinder->findOwner(
                UserIdentifier::fromTask($task),
                DedicatedOwner::find($task->workflow, $task->entity)
            );
        }

        return $owner ?? $this->ownerSelector->select($task);
    }
}
