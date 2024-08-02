<?php

namespace App\Core\BPMS\Services\OwnerConflictResolution;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\CreateFollowup;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Collection;

class UpdateTasksOwner
{
    public function __construct(
        private readonly TaskRepository $taskRepository,
        private readonly CreateFollowup $createFollowup,
    ) {
    }


    public function update(array $taskIds, User $owner): array
    {
        /** @var Task $task */
        $tasks = $this->getTasks($taskIds);
        foreach ($tasks as $task) {
            $followupData = $this->getFollowupData($task, $owner);
            $this->createFollowup->execute($followupData);

            $task->owner_id = $owner->id;
            $task->save();
        }

        return $tasks
            ->pluck('id')
            ->toArray();
    }

    private function getTasks(array $taskIds): Collection
    {
        return $this->taskRepository
            ->newQuery()
            ->whereIn('id', $taskIds)
            ->where('owner_id', '!=', null)
            ->get();
    }

    private function getFollowupData(Task $task, User $owner): FollowupDTO
    {
        $followupData = new FollowupDTO($task, FollowupType::Refer);
        $followupData->result = trans('bpms::fix-call-conflict.followup_description', [
            'owner' => $owner->full_name,
        ]);
        $followupData->nextFollowupDate = $task->next_followup_date;
        $followupData->referToId = $owner->id;

        return $followupData;
    }
}
