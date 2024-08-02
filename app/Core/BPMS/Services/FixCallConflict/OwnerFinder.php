<?php

namespace App\Core\BPMS\Services\FixCallConflict;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OwnerFinder
{
    public function __construct(
        private readonly WorkflowRepository $workflowRepository,
        private readonly UserRepository     $userRepository,
    ) {
    }

    public function find(object $data, array $taskIds): ?User
    {
        $ownerId = $this->findTopOwnerIdForUser($data);
        if (null === $ownerId) {
            $ownerId = $this->findFirstOwnerIdForUser($taskIds);
        }

        if (null === $ownerId) {
            return null;
        }

        return $this->userRepository
            ->newQuery()
            ->where('id', '=', $ownerId)
            ->first();
    }

    private function findTopOwnerIdForUser(object $data): ?int
    {
        $topOwner = Followup::query()
            ->selectRaw('created_by, count(id) as followup_count')
            ->whereNotIn('type', [FollowupType::AutoAction, FollowupType::Dispatch, FollowupType::TaskChanges])
            ->whereNotNull('created_by')
            ->whereHas('task', function (Builder $query) use ($data) {
                $query->where($data->identifier_type, '=', $data->identifier);
            })
            ->groupBy('created_by')
            ->orderByDesc('followup_count')
            ->first();

        return $topOwner?->created_by;
    }

    private function findFirstOwnerIdForUser(array $taskIds): ?int
    {
        return Task::query()
            ->whereIn('id', $taskIds)
            ->whereNotIn('owner_id', $this->workflowRepository->allWorkflowManagerIds())
            ->whereNotNull('owner_id')
            ->orderByDesc('created_at')
            ->select(['owner_id'])
            ->first()
            ?->owner_id;
    }
}
