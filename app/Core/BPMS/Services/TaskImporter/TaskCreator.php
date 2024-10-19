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

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Services\CreateTask;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\General\Utilities\OrNull;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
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
        User $currentUser,
        array $record,
    ): void {
        $taskData = $this->recordMapper
            ->mapTaskData(
                $importerDTO,
                $record,
            )
        ;
        $taskData->userId      = $this->findUser($record)?->id;
        $taskData->creator     = $this->getCreator($record, $currentUser);
        $taskData->priority    = $this->getPriority($record);
        $taskData->description = $this->getDescription($taskData, $record);
        $taskData->pinned = $importerDTO->pinned;
        $task                  = $this->createTask->execute($taskData);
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
        return trans(
            'bpms::import-tasks.first_followup_description',
            [
                'creator' => $creator->full_name,
                'date'    => nice_date(now()),
                'owner'   => $task->owner?->full_name ?? 'نامشخص',
            ]
        );
    }

    private function getCreator(array $record, User $currentUser): User
    {
        if (empty($record['created_by'])) {
            return $currentUser;
        }

        $creator = $this->userRepository
            ->find($record['created_by'])
        ;
        if (null !== $creator) {
            return $creator;
        }

        return $currentUser;
    }

    private function getPriority(array $record): TaskPriority
    {
        if (empty($record['priority'])) {
            return TaskPriority::Medium;
        }

        try {
            return TaskPriority::from($record['priority']);
        } catch (\Throwable $exception) {
            return TaskPriority::Medium;
        }
    }

    private function findUser(array $record): ?User
    {
        return TaskUtility::findUser(
            $record['mobile'],
            $record['email'] ?? null,
            OrNull::intOrNull($record['user_id'])
        );
    }

    private function getDescription(TaskDTO $taskData, array $record): string
    {
        if (!empty($record['description'])) {
            $taskData->description = $record['description'];

            return '';
        }
        $relatedEntity = EntitiesMap::getEntity(
            $taskData->entityType,
            $taskData->entityId
        );

        return trans(
            'bpms::import-tasks.default_description',
            [
                'product' => TaskUtility::getRelatedEntityTitle($relatedEntity),
                'date'    => nice_date(now()),
            ]
        );
    }
}
