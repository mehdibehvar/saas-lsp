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

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Criteria\RelatedTaskCriteria;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

class TaskRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'                     => '=',
        'current_state_position' => 'in',
        'priority'               => 'in',
    ];

    public function model()
    {
        return Task::class;
    }

    public function isThereATask(
        Workflow $workflow,
        TaskDTO $taskData,
        ?int $ignoreTaskId = null
    ): ?Task {
        return $this
            ->pushCriteria(new RelatedTaskCriteria($taskData->userId, $taskData->mobile, $taskData->email))
            ->where('entity_type', $taskData->entityType)
            ->where('entity_id', $taskData->entityId)
            ->whereHas('workflow', static function (Builder $query) use ($workflow): void {
                $query->where('type', '=', $workflow->type);
            })
            ->when(null !== $ignoreTaskId, static function (Builder $query) use ($ignoreTaskId): void {
                $query->where('id', '!=', $ignoreTaskId);
            })
            ->first()
        ;
    }
}
