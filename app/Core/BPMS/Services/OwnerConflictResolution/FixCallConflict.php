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

namespace App\Core\BPMS\Services\OwnerConflictResolution;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\BalanceState;
use App\Core\BPMS\Services\OwnerConflictResolution\Exceptions\CallConflictException;
use App\Core\BPMS\Services\OwnerFinder\Exceptions\OwnerFinderException;
use App\Core\BPMS\Services\OwnerFinder\MainOwnerFinder;
use App\Core\BPMS\Services\TaskOwnerUpdater\UpdateTaskOwner;
use App\Core\BPMS\Services\TaskOwnerUpdater\UpdateTaskOwnerDTO;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Support\Collection;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class FixCallConflict
{
    private array $updatedTaskIds = [];

    private bool $cliMode = false;

    private ?ProgressBar $progressBar = null;

    public function __construct(
        private readonly MainOwnerFinder $ownerFinder,
        private readonly UserRepository $userRepository,
        private readonly TaskRepository $taskRepository,
        private readonly UpdateTaskOwner $updateTaskOwner,
    ) {
    }

    /**
     * @throws CallConflictException
     * @throws OwnerFinderException
     */
    public function fix(): int
    {
        $chunk   = 25;
        $counter = 0;

        $totalCount = FixCallConflictRepo::getTotalCount();
        if ($totalCount <= 0) {
            return 0;
        }

        if ($this->cliMode) {
            $this->startProgressBar($totalCount);
        }

        while ($this->processChunk($chunk, $counter)) {
            ++$counter;
        }

        return \count(array_unique($this->updatedTaskIds));
    }

    public function inCliMode(): self
    {
        $this->progressBar = new ProgressBar(new ConsoleOutput());
        $this->cliMode     = true;

        return $this;
    }

    /**
     * @throws CallConflictException
     */
    private function startProgressBar(int $totalCount): void
    {
        if (!$this->cliMode || null === $this->progressBar) {
            throw CallConflictException::progressBarException();
        }

        $this->progressBar->start($totalCount);
    }

    /**
     * @throws CallConflictException
     * @throws OwnerFinderException
     */
    private function processChunk(int $chunk, int $counter): bool
    {
        $initialData = $this->getInitialData($chunk, $counter);

        if (empty($initialData)) {
            return false;
        }

        $this->updatedTaskIds = $this->processData($initialData);

        return true;
    }

    private function getInitialData(int $chunk, int $counter): array
    {
        return FixCallConflictRepo::getChunkedData($chunk, $chunk * $counter);
    }

    /**
     * @throws CallConflictException
     * @throws OwnerFinderException
     */
    private function processData(array $initialData): array
    {
        $taskIds = [];

        foreach ($initialData as $data) {
            if (!$this->hasMultipleOwner($data)) {
                continue;
            }

            $taskIds = array_merge($taskIds, $this->processTasks($data));
            $this->advanceProgress();
        }

        return $taskIds;
    }

    /**
     * @throws OwnerFinderException
     */
    private function processTasks($data): array
    {
        $taskIds = [];

        foreach ($this->getTasks($data) as $task) {
            $task = $this->handleTaskOwner($task);
            if (null !== $task) {
                $taskIds[] = $task->id;
            }
        }

        return $taskIds;
    }


    private function getFollowupDescription(User $owner): string
    {
        return trans(
            'bpms::fix-call-conflict.followup_description',
            [
                'owner' => $owner->full_name,
            ]
        );
    }

    /**
     * @throws CallConflictException
     */
    private function hasMultipleOwner(object $data): bool
    {
        if (!property_exists($data, 'owner_ids')) {
            throw CallConflictException::invalidData();
        }

        $uniqueOwnerIds = array_unique(explode(',', $data->owner_ids));

        return \count($uniqueOwnerIds) > 1;
    }

    private function updateTaskOwner(Task $task, User $owner): Task
    {
        $this->updateTaskOwner->update(
            new UpdateTaskOwnerDTO(
                task            : $task,
                owner           : $owner,
                description     : $this->getFollowupDescription($owner),
                nextFollowupDate: $task->next_followup_date,
                followupType    : FollowupType::Refer
            )
        );

        return $task;
    }

    private function getTasks(object $data): Collection
    {
        $taskIds = array_filter(
            explode(',', $data->task_ids)
        );

        return $this->taskRepository
            ->newQuery()
            ->whereIn('id', $taskIds)
            ->get()
        ;
    }

    /**
     * @throws OwnerFinderException
     */
    private function findPrimaryOwner(Task $task): ?User
    {
        return $this->ownerFinder->findOwner($task);
    }

    /**
     * @param mixed $task
     *
     * @throws OwnerFinderException
     */
    private function handleTaskOwner(Task $task): ?Task
    {
        $owner = $this->findPrimaryOwner($task);
        if (null === $owner) {
            return null;
        }
        $balanceState = BalanceState::getInstance();
        $balanceState->updateOwnerState($owner->id);

        return $this->updateTaskOwner($task, $owner);
    }

    /**
     * @throws CallConflictException
     */
    private function advanceProgress(): void
    {
        if (! $this->cliMode) {
            return;
        }

        if (null === $this->progressBar) {
            throw CallConflictException::progressBarException();
        }

        $this->progressBar->advance();
    }
}
