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
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\TaskDispatcher;
use Illuminate\Contracts\Events\Dispatcher;

class UpdateTask
{
    public function __construct(
        private readonly Dispatcher     $dispatcher,
        private readonly TaskDispatcher $taskDispatcher,
        private readonly TaskRepository $taskRepository,
    ) {
    }

    /**
     * @throws \RuntimeException
     */
    public function execute(Task $task, TaskDTO $taskData): Task
    {
        $duplicatedTask = $this->findDuplicatedTask($taskData, $task->id);
        if (null !== $duplicatedTask) {
            $description = trans('bpms::followup-messages.duplicated_task', [
                'user' => $currentUser?->full_name ?? $taskData->fullName,
                'form' => $taskData->workflow->name_fa,
            ]);
            event(new DuplicateTaskRequested($duplicatedTask, $taskData, $description));

            throw DuplicateTaskException::duplicated($duplicatedTask);
        }

        $task = TaskMapper::entityMap($task, $taskData);
        $task->save();

        return $task;
    }

    private function findDuplicatedTask(TaskDTO $taskData, ?int $ignoreTaskId = null): ?Task
    {
        if (! $taskData->workflow->prevent_duplicates) {
            return null;
        }

        return $this->taskRepository->isThereATask($taskData, $ignoreTaskId);
    }
}
