<?php

namespace App\Core\BPMS\Contracts;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

abstract class Dispatcher
{
    public function __construct(protected Task $task, protected array $distributionPlan)
    {
    }

    abstract public function dispatch(): bool;

    /**
     * @param array|Carbon[] $dateRange
     * @return ?User
     */
    protected function findMostIdleEmployee(array $dateRange): ?User
    {
        return User::query()
            ->select(['id', 'display_name'])
            ->withCount(['tasksToFollow' => function ($query) use ($dateRange) {
                $query->whereBetween('next_followup_date', $dateRange);
            }])
            ->whereIn('id', $this->distributionPlan['owner_candidates'])
            ->get()->sortBy('tasks_to_follow_count')->first();
    }

    /**
     * @return array|Carbon[]
     */
    protected function availableDateRange(): array
    {
        $now = now();
        $i = 0;
        while ($i < 7) {
            $day = 0 != $i ? $now->addDay() : $now;
            $availableDate = $this->distributionPlan['hours'][strtolower($day->format('l'))] ?? null;
            if ($availableDate && ($availableDate['status'] ?? null) == 1) {
                return [
                    $now->setHour($availableDate['start'])->startOfHour(),
                    (clone $now)->setHour($availableDate['end'])->startOfHour()
                ];
            }
            ++$i;
        }

        return [now()->startOfDay(), now()->endOfDay()];
    }

    public function availableHours($dateRange)
    {
        $hours = [];
        $startRange = clone $dateRange[0];
        $endRange = clone $dateRange[1];
        while ($startRange <= $endRange) {
            $hours[] = $startRange->format('H');
            $startRange->addHour();
        }

        return $hours;
    }

    /**
     * @param int $employeeId
     * @param array|Carbon[] $dateRange
     * @return array
     */
    protected function employeeHourMap(int $employeeId, array $dateRange): array
    {
        $mostIdleEmployeeTasks = Task::query()
            ->where('owner_id', '=', $employeeId)
            ->where(function (Builder $query) use ($dateRange) {
                $query->whereBetween('next_followup_date', $dateRange);
            })
            ->select(['next_followup_date'])
            ->get();

        $employeeHourMap = $mostIdleEmployeeTasks
            ->groupBy(function ($item) {
                return date('H', strtotime($item->next_followup_date));
            })
            ->map(function ($item) {
                return $item->count();
            })
            ->toArray();
        asort($employeeHourMap);

        return $employeeHourMap;
    }

    protected function getEmployeeMostIdleHour(array $employeeHourMap, array $availableHours)
    {
        foreach ($availableHours as $hour) {
            if (!in_array($hour, $employeeHourMap)) {
                return $hour;
            }
        }

        return array_key_first($employeeHourMap);
    }

    protected function referToEmployee(User $referTo, Carbon $nextFollowupDate): void
    {
        Followup::new($this->task, FollowupType::Refer, [
            'next_followup_date' => $nextFollowupDate,
            'refer_to_id' => $referTo->id,
            'result' => "تسک مورد نظر توسط سیستم توزیع به $referTo->display_name ارجاع داده شد."
        ]);
        $this->task->owner_id = $referTo->id;
        $this->task->save();
    }
}
