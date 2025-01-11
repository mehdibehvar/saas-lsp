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

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\DTOs\SourceEntityDTO;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Repositories\SourceEntityRepository;
use App\Core\BPMS\Repositories\SourceRepository;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\OwnerConflictResolution\TaskAssignmentGuard;
use Illuminate\Contracts\Events\Dispatcher;

class CreateTask
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly TaskRepository $taskRepository,
        private readonly TaskAssignmentGuard $taskAssignmentGuard,
        private readonly SourceRepository $sourceRepository,
        private readonly SourceEntityRepository $sourceEntityRepo,
        private readonly CreateFollowup $createFollowup,
    ) {
    }

    /**
     * @throws DuplicateTaskException
     */
    public function execute(TaskDTO $taskData, string $requestDescription): Task
    {
        $duplicatedTask = $this->taskRepository->isThereATask($taskData);
        if (null !== $duplicatedTask) {
            $this->duplicateHandler($taskData, $duplicatedTask, $requestDescription);
        }

        $source = $this->sourceRepository
            ->where('title', '=', $taskData->sourceTitle)
            ->first()
        ;

        $task = TaskMapper::entityMap(
            task    : new Task(),
            taskData: $taskData,
            source  : $source
        );
        $task->save();

        $request = $this->storeRequestFollowup($task, $requestDescription);

        return $this->createTaskSourceEntities($taskData, $task);
    }

    private function duplicateHandler(
        TaskDTO $taskData,
        Task $duplicatedTask,
        string $requestDescription,
    ): void {
        event(
            new DuplicateTaskRequested(
                $duplicatedTask,
                $taskData,
                str_replace('ثبت شد', 'مجددا ثبت شد', $requestDescription),
            )
        );

        throw DuplicateTaskException::duplicated($duplicatedTask);
    }

    private function createTaskSourceEntities(
        TaskDTO $taskData,
        Task    $task
    ): Task {
        if (null === $taskData->sourceType || null === $taskData->sourceId) {
            return $task;
        }

        $sourceData = new SourceEntityDTO(
            taskId    : $task->id,
            entityType: $taskData->sourceType,
            entityId  : $taskData->sourceId
        );

        $this->sourceEntityRepo
            ->firstOrCreate($sourceData->toArray());

        return $task;
    }

    private function storeRequestFollowup(
        Task    $task,
        string  $requestDescription,
    ): Followup {
        $followupDTO = new FollowupDTO($task, FollowupType::Request);
        $followupDTO->result = $requestDescription;
        $followupDTO->creatorId = $task->creator?->id;
        $followupDTO->stateId = $task->state_id;

        return $this->createFollowup->execute($followupDTO);
    }
}
