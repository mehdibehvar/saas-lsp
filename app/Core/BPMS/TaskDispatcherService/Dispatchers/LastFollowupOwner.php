<?php

namespace App\Core\BPMS\TaskDispatcherService\Dispatchers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\TaskDispatcherService\Contracts\Dispatcher;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class LastFollowupOwner extends Dispatcher
{
    public function dispatch(): bool
    {
        /* @var ?Followup $lastTracking */
        $lastTracking = Followup::query()
            ->whereNotNull('created_by')
            ->where('type', '=', [FollowupType::Followup->value])
            ->whereIn('created_by', $this->distributionPlan['owner_candidates'])
            ->whereHas('task', function (Builder $query) {
                $query
                    ->where('owner_id', '!=', $this->task->owner_id)
                    ->where(function (Builder $query) {
                        $query
                            ->orWhere(function (Builder $query) {
                                $query->whereNotNull('user_id')
                                    ->where('user_id', '=', $this->task->user_id);
                            })
                            ->orWhere(function (Builder $query) {
                                $query->whereNotNull('mobile')
                                    ->where('mobile', '=', $this->task->mobile);
                            })
                            ->orWhere(function (Builder $query) {
                                $query->whereNotNull('email')
                                    ->where('email', '=', $this->task->email);
                            });
                    });
            })
            ->orderByDesc('created_at')->first();
        if (!$lastTracking || !$lastTracking->task?->owner_id) {
            return false;
        }
        /* @var ?User $employee */
        $employee = User::query()->find($lastTracking->task?->owner_id);
        if (!$employee) {
            return false;
        }

        return $this->referToEmployee(
            $employee,
            $this->nextFollowUpDateRecognition($employee->id)
        );
    }
}
