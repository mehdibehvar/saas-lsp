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

use App\Core\BPMS\Criteria\WaitingForDistribution;
use App\Core\BPMS\DTOs\BulkDispatchDTO;
use App\Core\BPMS\DTOs\ManualDispatchDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelector;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelector;
use App\Core\BPMS\Services\DistributionTask\Responses\ManualDispatchResponse;
use App\Core\BPMS\Services\OwnerFinder\MainOwnerFinder;
use App\Core\BPMS\Services\TaskOwnerUpdater\UpdateTaskOwner;
use App\Core\BPMS\Services\TaskOwnerUpdater\UpdateTaskOwnerDTO;
use App\Core\Notify\Utilities\WorkflowDistributionPlan;
use App\Core\User\Entities\User;
use Prettus\Repository\Exceptions\RepositoryException;

class ManualDispatcher
{
    public function __construct(
        private readonly UpdateTaskOwner $updateTaskOwner,
        private readonly OwnerSelector $ownerSelector,
        private readonly DatetimeSelector $datetimeSelector,
        private readonly MainOwnerFinder $mainOwnerFinder,
        private readonly TaskRepository $taskRepository,
        private readonly ManualDispatchResponse $response,
    ) {
    }

    /**
     * @throws DispatchException|RepositoryException
     */
    public function bulkDispatch(BulkDispatchDTO $bulkDispatchData): ManualDispatchResponse
    {
        if (!WorkflowDistributionPlan::isValid($bulkDispatchData->workflow)) {
            throw DispatchException::planDoesNotExists();
        }

        $this->taskRepository
            ->newQuery()
            ->whereIn('id', $bulkDispatchData->taskIds);

        if (! $bulkDispatchData->dispatchAll) {
            $this->taskRepository->pushCriteria(new WaitingForDistribution($bulkDispatchData->workflow->id));
        }

        $this->taskRepository->chunkById(
                25,
                function ($tasks) use ($bulkDispatchData): void {
                    /** @var Task $task */
                    foreach ($tasks as $task) {
                        $this->dispatch(
                            new ManualDispatchDTO(
                                task            : $task,
                                owners          : $bulkDispatchData->owners,
                                dispatcher      : $bulkDispatchData->dispatcher,
                                ownerSelector   : $bulkDispatchData->ownerSelector,
                                datetimeSelector: $bulkDispatchData->datetimeSelector,
                                nextFollowupDate: $bulkDispatchData->nextFollowupDate,
                                pinned          : $bulkDispatchData->pinned,
                                ignoreFixCallConflict: $bulkDispatchData->ignoreFixCallConflict,
                            )
                        );
                    }
                }
            )
        ;

        return $this->response;
    }

    /**
     * @throws \App\Core\BPMS\Services\OwnerFinder\Exceptions\OwnerFinderException
     */
    public function dispatch(ManualDispatchDTO $dispatchData): void
    {
        [$owner, $isMainOwner] = $this->findOwner($dispatchData);
        if (null === $owner) {
            return;
        }
        $nextFollowupDate = $dispatchData->nextFollowupDate ?? $this->datetimeSelector->select(
            $dispatchData->task,
            $owner,
            $dispatchData->datetimeSelector
        );
        $this->updateTaskOwner->update(
            new UpdateTaskOwnerDTO(
                task            : $dispatchData->task,
                owner           : $owner,
                description     : $this->getFollowupDescription($owner, $dispatchData->dispatcher),
                nextFollowupDate: $nextFollowupDate,
                followupType    : FollowupType::Dispatch,
                updater         : $dispatchData->dispatcher,
                pinned: $dispatchData->pinned
            )
        );
        if ($isMainOwner) {
            $this->updateCallConflictState($owner);

            return;
        }
        $this->updateAlgorithmState($owner);
    }

    /**
     * @throws \App\Core\BPMS\Services\OwnerFinder\Exceptions\OwnerFinderException
     */
    private function findOwner(ManualDispatchDTO $dispatchData): array {
        $task = $dispatchData->task;
        $availableOwnerIds = $dispatchData->owners;
        $selector = $dispatchData->ownerSelector;
        if (! $this->isCallConflictEnabled($dispatchData)) {
            return [
                $this->ownerSelector->select($task, $availableOwnerIds, $selector),
                false,
            ];
        }

        $owner = $this->mainOwnerFinder->findOwner($task);
        if (null !== $owner) {
            return [$owner, true];
        }

        return [
            $this->ownerSelector->select($task, $availableOwnerIds, $selector),
            false,
        ];
    }

    private function isCallConflictEnabled(ManualDispatchDTO $dispatchData): bool
    {
        if ($dispatchData->ignoreFixCallConflict) {
            return false;
        }

        return $dispatchData->task->workflow->fix_call_conflict;
    }

    private function updateAlgorithmState(User $owner): void
    {
        $this->response->algorithmOwners[] = $owner->id;
        $this->response->algorithmOwners   = array_unique($this->response->algorithmOwners);
        ++$this->response->algorithmDistributedCount;
    }

    private function updateCallConflictState(User $owner): void
    {
        $this->response->callConflictOwners[] = $owner->id;
        $this->response->callConflictOwners   = array_unique($this->response->callConflictOwners);
        ++$this->response->callConflictDistributedCount;
    }

    private function getFollowupDescription(User $owner, ?User $dispatcher = null): string
    {
        return trans(
            'bpms::dispatcher.dispatched',
            [
                'dispatcher' => $dispatcher->full_name ?? 'سیستم',
                'owner'      => $owner->full_name,
            ]
        );
    }
}
