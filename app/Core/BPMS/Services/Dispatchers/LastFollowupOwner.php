<?php

namespace App\Core\BPMS\Services\Dispatchers;

use App\Core\BPMS\Contracts\Dispatcher;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class LastFollowupOwner extends Dispatcher
{
    public function dispatch(): bool
    {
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
        if (!$lastTracking) {
            return false;
        }
        $employee = User::query()->find($lastTracking->owner_id);
        if (!$employee) {
            return false;
        }

        $availableDateRange = $this->availableDateRange();
        $availableHours = $this->availableHours($availableDateRange);
        $employeeHourMap = $this->employeeHourMap($employee->id, $availableDateRange);
        $hour = $this->getEmployeeMostIdleHour($employeeHourMap, $availableHours);

        $this->referToEmployee($employee, now()->setHour($hour)->startOfHour());

        return true;
    }
}
