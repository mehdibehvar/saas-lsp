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

namespace App\Core\BPMS\Services\DelayedTaskMonitoring;

use App\Core\BPMS\Criteria\DelayedTaskCriteria;
use App\Core\BPMS\Repositories\TaskRepository;
use Illuminate\Support\Collection;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class DelayedTaskMonitor
{
    private int $updatedTasksCount = 0;

    private bool $cliMode = false;

    private ?ProgressBar $progressBar = null;

    public function __construct(
        private readonly TaskRepository $taskRepository,
    ) {
    }

    public function inCliMode(): self
    {
        $this->progressBar = new ProgressBar(new ConsoleOutput());
        $this->cliMode     = true;

        return $this;
    }

    public function monitor(): int
    {
        if ($this->cliMode) {
            $this->progressBar->start(
                $this->taskRepository
                    ->pushCriteria(new DelayedTaskCriteria())
                    ->count()
            );
        }

        $this->taskRepository
            ->newQuery()
            ->with(['state', 'workflow'])
            ->pushCriteria(new DelayedTaskCriteria())
            ->chunkById(
                25,
                function ($results): void {
                    $this->handleTasks($results);
                }
            )
        ;

        return $this->updatedTasksCount;
    }

    private function handleTasks(array|Collection $tasks): void
    {
        /** @var \App\Core\BPMS\Entities\Task $task */
        foreach ($tasks as $task) {
            $task
                ->state
                ->delayed_action_type
                ->getAction()
                ->execute($task)
            ;
            ++$this->updatedTasksCount;
            if ($this->cliMode) {
                $this->progressBar->advance();
            }
        }
    }
}
