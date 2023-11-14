<?php

namespace App\Core\BPMS\Services\Timeline;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TimelineStats
{
    private Collection $successfulTasks;

    private int $successfulTasksCount;

    private int $successfulTotalIncome;

    public function __construct(
        private readonly string $workflowType,
        private readonly User $owner,
    )
    {
    }

    public function prepareData(): self
    {
        $this->setSuccessfulTasks();
        $this->setSuccessfulTaskData();

        return $this;
    }

    public function setSuccessfulTaskData(): void
    {
        $data = $this->baseQuery()
            ->selectRaw('count(*) as count')
            ->selectRaw('sum(income) as totalIncome')
            ->first();
        $this->successfulTasksCount = $data->count ?? 0;
        $this->successfulTotalIncome = $data->totalIncome ?? 0;
    }

    public function setSuccessfulTasks(): void
    {
        $this->successfulTasks = $this->baseQuery()
            ->select(['full_name', 'income', 'paid_at', 'user_id', 'entity_type', 'entity_id'])
            ->with(['user', 'entity'])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();
    }

    private function baseQuery(): Builder
    {
        $dateRange = new DateRange(
            now()->startOfDay(),
            now()->endOfDay()
        );

        return Task::query()
            ->whereBetween('paid_at', $dateRange->toArray())
            ->where('owner_id', '=', $this->owner->id)
            ->whereHas('workflow', function (Builder $query) {
                $query->where('type', '=', $this->workflowType);
            })
            ->whereHas('state', function (Builder $query) {
                $query->where('position', '=', StatePosition::FinalSuccess);
            });
    }

    public function noSale(): bool
    {
        return 0 == $this->successfulTasksCount;
    }

    public function successfulTasks(): Collection
    {
        return $this->successfulTasks;
    }

    public function successfulTasksCount(): int
    {
        return $this->successfulTasksCount;
    }

    public function successfulTotalIncome(): int
    {
        return $this->successfulTotalIncome;
    }
}
