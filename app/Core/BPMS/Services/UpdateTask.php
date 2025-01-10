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

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Exceptions\InvalidOwnerException;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Repositories\TaskRepository;
use Illuminate\Contracts\Events\Dispatcher;

class UpdateTask
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly TaskRepository $taskRepository,
    ) {
    }

    /**
     * @throws \RuntimeException
     * @throws InvalidOwnerException
     */
    public function execute(Task $task, TaskDTO $taskData): Task
    {
        $duplicatedTask = $this->taskRepository->isThereATask($taskData, $task->id);
        if (null !== $duplicatedTask) {
            $this->duplicateHandler($taskData, $duplicatedTask);
        }

        // Prevent the change of the owner
        if ($taskData->ownerId !== $task->owner_id) {
            throw InvalidOwnerException::cannotChangeOwner();
        }

        $task = TaskMapper::entityMap($task, $taskData);
        $task->save();

        return $task;
    }

    private function duplicateHandler(
        TaskDTO $taskData,
        Task $duplicatedTask
    ): void {
        $description = trans('bpms::followup-messages.duplicated_task', [
            'user' => $taskData->creator?->full_name ?? $taskData->fullName,
            'form' => $taskData->workflow->name_fa,
        ]);
        event(new DuplicateTaskRequested($duplicatedTask, $taskData, $description));

        throw DuplicateTaskException::duplicated($duplicatedTask);
    }
}
