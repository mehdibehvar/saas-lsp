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

use App\Core\BPMS\DTOs\SourceEntityDTO;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Mappers\SourceMapper;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Repositories\SourceEntityRepository;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\OwnerConflictResolution\TaskAssignmentGuard;
use Illuminate\Contracts\Events\Dispatcher;

class CreateTask
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly TaskRepository $taskRepository,
        private readonly TaskAssignmentGuard $taskAssignmentGuard,
        private readonly StoreSource $storeSource,
        private readonly SourceEntityRepository $sourceEntityRepo,
    ) {
    }

    /**
     * @throws DuplicateTaskException
     */
    public function execute(TaskDTO $taskData): Task
    {
        $duplicatedTask = $this->taskRepository->isThereATask($taskData);
        if (null !== $duplicatedTask) {
            $this->duplicateHandler($taskData, $duplicatedTask);
        }

        $source = $this->storeSource->execute(
            SourceMapper::createDTO($taskData->sourceTitle)
        );

        $task = TaskMapper::entityMap(
            task    : new Task(),
            taskData: $taskData,
            source  : ($source)
        );
        $task->save();

        if (null === $taskData->entityType || null === $taskData->entityId) {
            return $task;
        }

        $this->sourceEntityRepo
            ->firstOrCreate(
                new SourceEntityDTO(
                    taskId    : $task->id,
                    entityType: $taskData->entityType,
                    entityId  : $taskData->entityId
                )
            )
        ;

        return $task;
    }

    private function duplicateHandler(TaskDTO $taskData, Task $duplicatedTask): void
    {
        $description = trans('bpms::followup-messages.duplicated_task', [
            'user' => $taskData->creator?->full_name ?? $taskData->fullName,
            'form' => $taskData->workflow->name_fa,
        ]);
        event(new DuplicateTaskRequested($duplicatedTask, $taskData, $description));

        throw DuplicateTaskException::duplicated($duplicatedTask);
    }
}
