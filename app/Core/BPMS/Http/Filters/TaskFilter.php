<?php

namespace App\Core\BPMS\Http\Filters;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use phpDocumentor\Reflection\Types\This;

class TaskFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Task::query();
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

    public function relatedTo(?string $entityData): self
    {
        if (!$entityData) {
            return $this;
        }
        $data = explode(',', $entityData);
        $this->query->where('entity_type', '=', $data[0])
            ->where('entity_id', '=', $data[1]);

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

    public function onDateRange(string $dateRange, ?string $searchKey): self
    {
        if (!empty($searchKey)) {
            return $this;
        }

        $isDelayed = str_contains($dateRange, 'delayed');
        [$start, $end] = explode('-', $dateRange);
        $range = new DateRange(
            Carbon::parse($start)->startOfDay(),
            Carbon::parse($end)->startOfDay()
        );

        if (!$isDelayed) {
            $this->query->whereBetween('next_followup_date', $range->toArray());

            return $this;
        }

        $this->query
            ->whereHas('state', function (Builder $query) {
                $query->whereNotIn('position', [
                    StatePosition::FinalFailed, StatePosition::FinalSuccess, StatePosition::FinalClosed,
                ]);
            })
            ->where(function (Builder $query) use ($range) {
                $query
                    ->where(function (Builder $query) use ($range) {
                        $query->whereNull('next_followup_date')
                            ->orWhereBetween('next_followup_date', $range->toArray());
                    })
                    ->whereBetween('last_followup_date', $range->toArray());
            });

        return $this;
    }
}
