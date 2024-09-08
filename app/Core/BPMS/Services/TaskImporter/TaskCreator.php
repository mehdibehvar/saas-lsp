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

namespace App\Core\BPMS\Services\TaskImporter;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Services\CreateTask;
use App\Core\User\Entities\User;
use Illuminate\Contracts\Events\Dispatcher;

class TaskCreator
{
    public function __construct(
        private readonly RecordMapper $recordMapper,
        private readonly CreateTask $createTask,
        private readonly Dispatcher $dispatcher,
    ) {
    }

    public function create(
        TaskImporterDTO $importerDTO,
        User $creator,
        array $record,
    ): void {
        $taskData = $this->recordMapper->mapTaskData(
            $importerDTO,
            $record,
            $creator
        );
        $task = $this->createTask->execute($taskData);
        $this->dispatcher->dispatch(
            new CreatedTask($task, $taskData->creator)
        );
        $this->dispatcher->dispatch(
            new ManuallyCreatedTask(
                task        : $task,
                creator     : $taskData->creator,
                description : $this->getFirstFollowupDescription($taskData->creator, $task),
                followupType: FollowupType::Dispatch,
            )
        );
    }

    private function getFirstFollowupDescription(User $creator, Task $task): string
    {
        return trans('bpms::import-tasks.first_followup_description', [
            'creator' => $creator->full_name,
            'date'    => nice_date(now()),
            'owner'   => $task->owner?->full_name ?? 'نامشخص',
        ]);
    }
}
