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

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\TaskDispatcher;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use Illuminate\Contracts\Events\Dispatcher;

class CreateTask
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly TaskDispatcher $taskDispatcher
    ) {
    }

    /**
     * @throws \RuntimeException
     */
    public function execute(Workflow $workflow, TaskDTO $taskData): Task
    {
        if ($this->isDuplicated($workflow, $taskData)) {
            throw new \RuntimeException('پیش از این یک تسک مشابه تسک شما در سیستم ثبت شده است');
        }

        $task = resolve(TaskManager::class)
            ->prepare($workflow, $taskData)
        ;
        $task->save();
        $this->dispatcher->dispatch(new CreatedTask($task));
        $this->taskDispatcher->dispatch($task);

        return $task;
    }

    private function isDuplicated(Workflow $workflow, TaskDTO $taskData): bool
    {
        return $workflow->prevent_duplicates
            && null !== resolve(TaskRepository::class)
                ->isThereATask($workflow, $taskData)
        ;
    }
}
