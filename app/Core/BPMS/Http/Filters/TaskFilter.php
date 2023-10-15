<?php

namespace App\Core\BPMS\Http\Filters;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class TaskFilter extends EntityFilter
{
    public function __construct($query = null)
    {
        $this->query = $query ?? Task::query();
    }

    public function userTasks(User $user, bool $showAny): self
    {
        if ($this->showAllTasks($user, $showAny)) {
            return $this;
        }
        $this->query->where('owner_id', '=', $user->id);

        return $this;
    }

    private function showAllTasks(User $user, bool $showAny): bool
    {
        return $showAny && has_min_access(RoleLevel::Supervisor, 'bpms', $user);
    }

    public function relatedTo(?string $entityType, ?int $entityId): self
    {
        if (empty($entityType) || empty($entityId)) {
            return $this;
        }
        $this->query->where('entity_type', '=', $entityType)
            ->where('entity_id', '=', $entityId);

        return $this;
    }

    public function search(?string $searchKey): self
    {
        if (!$searchKey) {
            return $this;
        }
        $this->query->where(fn($query) => $query->where('user_id', '=', $searchKey)
            ->orWhere('email', 'LIKE', "%$searchKey%")
            ->orWhere('mobile', 'LIKE', "%$searchKey%")
            ->orWhere('full_name', 'LIKE', "%$searchKey%")
            ->orWhereHas('owner', function (Builder $query) use ($searchKey) {
                $query->where('display_name', 'LIKE', "%$searchKey%");
            }));

        return $this;
    }

    public function onDateRange(DateRange $dateRange, bool $isDelayed, bool $hasBeenSearched = false): self
    {
        if ($hasBeenSearched) {
            return $this;
        }

        if (!$isDelayed) {
            $this->query->whereBetween('next_followup_date', $dateRange->toArray());

            return $this;
        }

        $this->query
            ->whereHas('state', function (Builder $query) {
                $query->whereNotIn('position', [
                    StatePosition::FinalFailed, StatePosition::FinalSuccess, StatePosition::FinalClosed,
                ]);
            })
            ->where(function (Builder $query) use ($dateRange) {
                $query
                    ->where(function (Builder $query) use ($dateRange) {
                        $query->whereNull('next_followup_date')
                            ->orWhereBetween('next_followup_date', $dateRange->toArray());
                    })
                    ->whereBetween('last_followup_date', $dateRange->toArray());
            });

        return $this;
    }

    public function workflowType(WorkflowType $type): self
    {
        $this->query
            ->whereHas('workflow', function (Builder $query) use ($type) {
                $query->where('type', '=', $type);
            });

        return $this;
    }
}
