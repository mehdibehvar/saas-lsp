<?php

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\JustOwnerCandidates;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\WithDelayedTaskCount;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\WithDoingTaskCount;
use App\Criteria\FieldsSelection;

class MostIdleOwnerFinder
{
    public function __construct(
        private readonly OwnerRepository $ownerRepository
    ) {
    }

    public function find(DateRange $dateRange, array $availableOwnerIds)
    {
        $fields          = ['id', 'display_name'];
        $owners          = $this->ownerRepository
            ->pushCriteria(resolve(FieldsSelection::class, compact('fields')))
            ->pushCriteria(resolve(JustOwnerCandidates::class, [
                'ownerCandidates' => $availableOwnerIds
            ]))
            ->pushCriteria(resolve(WithDoingTaskCount::class, compact('dateRange')))
            ->pushCriteria(resolve(WithDelayedTaskCount::class))
            ->get()
        ;

        if ($owners->isEmpty()) {
            throw new \RuntimeException(
                trans('bpms::dispatcher.owner_not_fount')
            );
        }

        $owners->each(static function ($owner): void {
            // Applying the penalty factor for delayed tasks.
            $delayedTaskPenalty           = $owner->delayed_tasks_count * setting('delayed_task_penalty_factor', 2);
            $owner->count_tasks_to_follow = $delayedTaskPenalty + $owner->incoming_tasks_count;
        });

        return $owners
            ->sortBy('count_tasks_to_follow')
            ->first()
        ;
    }
}
