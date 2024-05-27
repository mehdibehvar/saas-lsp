<?php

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
        'id' => '=',
        'current_state_position' => 'in',
        'priority' => 'in',
    ];

    public function model()
    {
        return Task::class;
    }

    public function isThereATask(
        Workflow $workflow,
        TaskDTO $taskData,
        ?int $ignoreTaskId = null
    ) {
        return $this
            ->pushCriteria(new RelatedTaskCriteria($taskData->userId, $taskData->mobile, $taskData->email))
            ->where('entity_type', $taskData->entityType)
            ->where('entity_id', $taskData->entityId)
            ->whereHas('workflow', function (Builder $query) use ($workflow): void {
                $query->where('type', '=', $workflow->type);
            })
            ->when(null !== $ignoreTaskId, static function (Builder $query) use ($ignoreTaskId): void {
                $query->where('id', '!=', $ignoreTaskId);
            })
            ->first();
    }
}
