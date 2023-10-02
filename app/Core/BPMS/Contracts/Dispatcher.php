<?php

namespace App\Core\BPMS\Contracts;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

abstract class Dispatcher
{
    public function __construct(protected Task $task, protected array $distributionPlan)
    {
    }

    abstract public function dispatch(): bool;

    /**
     * @param int $employeeId
     * @return Carbon
     */
    protected function nextFollowUpDateRecognition(int $employeeId): Carbon
    {
        [$startRange, $endRange] = $this->availableDateRange();
        $availableHours = $this->availableHours($startRange, $endRange);
        $mostIdleEmployeeHourMap = $this->employeeHourMap($employeeId, $startRange, $endRange);
        $hour = $this->getEmployeeMostIdleHour($mostIdleEmployeeHourMap, $availableHours);

        return $startRange->setHour($hour)->startOfHour();
    }

    /**
     * @param Carbon $startRange
     * @param Carbon $endRange
     * @return ?User
     */
    protected function findMostIdleEmployee(Carbon $startRange, Carbon $endRange): ?User
    {
        return User::query()
            ->select(['id', 'display_name'])
            ->withCount(['tasksToFollow' => function ($query) use ($startRange, $endRange) {
                $query->whereBetween('next_followup_date', [$startRange->startOfHour(), $endRange->endOfHour()]);
            }])
            ->whereIn('id', $this->distributionPlan['owner_candidates'])
            ->get()->sortBy('tasks_to_follow_count')->first();
    }

    /**
     * @return array<Carbon>
     */
    protected function availableDateRange(): array
    {
        $now = now();
        $i = 0;
        $preferredTimeToCall = $this->getPreferredTimeToCall();
        while ($i < 7) {
            $day = (0 != $i) ? $now->addDay() : $now;
            $availableRangeTime = $this->distributionPlan['hours'][strtolower($day->format('l'))] ?? null;

            if (!$availableRangeTime || ($availableRangeTime['status'] ?? null) != 1) {
                ++$i;
                continue;
            }

            if (!empty($preferredTimeToCall)) {
                [$startPreferred, $endPreferred] = explode('-', $preferredTimeToCall);
                if ($endPreferred < $availableRangeTime['start']) {
                    ++$i;
                    continue;
                }
                if ($startPreferred > $availableRangeTime['start']) {
                    $availableRangeTime['start'] = $startPreferred;
                }
                if ($endPreferred < $availableRangeTime['end']) {
                    $availableRangeTime['end'] = $endPreferred;
                }
            }

            $endRange = (clone $now)->setHour($availableRangeTime['end'])->startOfHour();
            if ($endRange->isPast()) {
                ++$i;
                continue;
            }

            $startRange = $now->setHour($availableRangeTime['start'])->startOfHour();
            if ($startRange->isPast()) {
                $startRange = now()->addHour()->startOfHour();
            }

            return [$startRange, $endRange];
        }

        return [now(), now()->endOfDay()];
    }

    /**
     * @param Carbon $startRange
     * @param Carbon $endRange
     * @return array
     */
    protected function availableHours(Carbon $startRange, Carbon $endRange): array
    {
        $hours = [];
        $startRange = clone $startRange;
        $endRange = clone $endRange;
        if ($startRange->isToday()) {
            $startRange = now()->addHour()->startOfHour();
        }
        while ($startRange <= $endRange) {
            $hours[] = $startRange->format('H');
            $startRange->addHour();
        }

        return $hours;
    }

    /**
     * @param int $employeeId
     * @param Carbon $startRange
     * @param Carbon $endRange
     * @return array
     */
    protected function employeeHourMap(int $employeeId, Carbon $startRange, Carbon $endRange): array
    {
        /* @var Collection<Task> $mostIdleEmployeeTasks */
        $mostIdleEmployeeTasks = Task::query()
            ->where('owner_id', '=', $employeeId)
            ->where(function (Builder $query) use ($startRange, $endRange) {
                $query->whereBetween('next_followup_date', [$startRange->startOfHour(), $endRange->endOfHour()]);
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

    /**
     * @return string|null
     */
    protected function getPreferredTimeToCall(): ?string
    {
        return $this->task->payload['timeToCall'] ?? '';
    }

    /**
     * @param User $referTo
     * @param Carbon $nextFollowupDate
     * @return void
     */
    protected function referToEmployee(User $referTo, Carbon $nextFollowupDate): void
    {
        $preferredTimeToCall = $this->getPreferredTimeToCall();
        if (!empty($preferredTimeToCall)) {
            $preferredTimeToCall = str_replace('-', ' الی ', $preferredTimeToCall);
            $preferredTimeToCall = sprintf('ساعت ترجیحی تماس با کاربر %s می باشد.', $preferredTimeToCall) . '<br />';
        }
        Followup::new($this->task, FollowupType::Refer, [
            'next_followup_date' => $nextFollowupDate,
            'refer_to_id' => $referTo->id,
            'result' => $preferredTimeToCall . sprintf(
                    'تسک مورد نظر توسط سیستم توزیع به %s ارجاع داده شد.',
                    $referTo->display_name
                ),
        ]);
        $this->task->owner_id = $referTo->id;
        $this->task->save();
    }
}
