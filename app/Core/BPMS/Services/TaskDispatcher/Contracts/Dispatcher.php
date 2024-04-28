<?php

namespace App\Core\BPMS\Services\TaskDispatcher\Contracts;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use RuntimeException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

abstract class Dispatcher
{
    private const maxTaskInOneHour = 7;

    public function __construct(
        protected Task  $task,
        protected array $distributionPlan
    ) {
    }

    abstract public function dispatch(): bool;

    /**
     * @param  DateRange  $dateRange
     * @param  int  $followerId
     * @return Carbon
     */
    protected function diagnosisOfTheNextFollowUpDate(DateRange $dateRange, int $followerId): Carbon
    {
        $hour = $this->getFollowerMostIdleHour($followerId, $dateRange);
        $minute = $this->getFollowerMostIdleMinute(
            $followerId,
            new DateRange(
                $dateRange->start->setHour($hour)->startOfHour(),
                $dateRange->end->setHour($hour)->endOfHour()
            )
        );

        return $dateRange->start->setHour($hour)->setMinute($minute)->startOfMinute();
    }

    protected function getFollowerMostIdleHour(int $followerId, DateRange $dateRange): int
    {
        $availableHours = $this->availableHours($dateRange);
        $followerHourMap = $this->followerTasksMap($followerId, $dateRange, 'H');
        foreach ($availableHours as $hour) {
            if (! in_array($hour, array_keys($followerHourMap))) {
                return (int) $hour;
            }
        }

        return (int) array_key_first($followerHourMap);
    }

    /**
     * @param  DateRange  $dateRange
     * @return array
     */
    protected function availableHours(DateRange $dateRange): array
    {
        $hours = [];
        $startRange = clone $dateRange->start;
        $endRange = clone $dateRange->end;
        if ($startRange->isToday() && $startRange < now()->addHours($this->propagationDelay())) {
            $startRange = now()->addHours($this->propagationDelay());
        }
        while ($startRange <= $endRange) {
            $hours[] = $startRange->format('H');
            $startRange->addHour();
        }

        return $hours;
    }

    protected function getFollowerMostIdleMinute(int $followerId, DateRange $dateRange): int
    {
        $followerMinuteMap = $this->followerTasksMap($followerId, $dateRange, 'i');
        $availableMinute = $this->availableMinutes();
        if (empty($followerMinuteMap)) {
            // When the user has no tasks at this hour.
            return Arr::random($availableMinute);
        }

        foreach ($availableMinute as $minute) {
            if (! in_array($minute, array_keys($followerMinuteMap))) {
                return $minute;
            }
        }

        return array_key_first($followerMinuteMap);
    }

    protected function availableMinutes(): array
    {
        $minutes = [];
        $step = 60 / self::maxTaskInOneHour;
        $i = $step;
        while ($i <= 60) {
            $minutes[] = (int) $i;
            $i += $step;
        }

        return collect($minutes)->shuffle()->toArray();
    }

    /**
     * @param  int  $followerId
     * @param  DateRange  $dateRange
     * @param  string  $groupBy
     * @return array
     */
    protected function followerTasksMap(int $followerId, DateRange $dateRange, string $groupBy): array
    {
        /** @var Collection<Task> $followerTasks */
        $followerTasks = Task::query()
            ->where('owner_id', '=', $followerId)
            ->whereHas('workflow', function (Builder $query) {
                $query->whereIn('type', [WorkflowType::Crm, WorkflowType::Sale]);
            })
            ->where(function (Builder $query) use ($dateRange) {
                $query->onDateRange($dateRange);
            })
            ->select(['next_followup_date'])
            ->get();

        if ($followerTasks->isEmpty()) {
            return [];
        }

        $map = $followerTasks
            ->groupBy(function ($item) use ($groupBy) {
                return date($groupBy, strtotime($item->next_followup_date));
            })
            ->map(function ($item) {
                return $item->count();
            })
            ->toArray();
        asort($map);

        return $map;
    }

    /**
     * @param  DateRange  $dateRange
     * @param  array|null  $availableOwnerIds
     * @return ?User
     *
     * We need to find the employee who has the least number of tasks
     * These tasks should include delayed tasks
     */
    protected function findMostIdleFollower(DateRange $dateRange, ?array $availableOwnerIds = null): ?User
    {
        $users = User::query()
            ->select(['id', 'display_name'])
            ->withCount(['tasksToFollow as incoming_tasks_count' => function (Builder $query) use ($dateRange) {
                $newDateRange = new DateRange(now(), $dateRange->end);
                $query
                    ->whereHas('state', function (Builder $query) {
                        $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
                    })
                    ->onDateRange($newDateRange);
            }])
            ->withCount(['tasksToFollow as delayed_tasks_count' => function (Builder $query) use ($dateRange) {
                // To include delayed tasks
                $query
                    ->whereHas('state', function (Builder $query) {
                        $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
                    })
                    ->lessThanDate(now());
            }])
            ->whereIn('id', $availableOwnerIds ?? $this->distributionPlan['owner_candidates'])
            ->get();

        $users->each(function ($user) {
            // Applying the penalty factor for delayed tasks.
            $user->count_tasks_to_follow = ($user->delayed_tasks_count * setting('delayed_task_penalty_factor', 2))
                + $user->incoming_tasks_count;
        });

        return $users->sortBy('count_tasks_to_follow')->first();
    }

    /**
     * @param  Carbon|null  $startAt
     * @return DateRange
     */
    protected function availableDateRange(Carbon $startAt = null): DateRange
    {
        $now = $startAt ?? now();
        $i = 0;
        $preferredTimeToCall = $this->getPreferredTimeToCall();
        while ($i < 7) {
            $day = (0 != $i) ? $now->addDay() : $now;
            $availableRangeTime = $this->distributionPlan['hours'][strtolower($day->format('l'))] ?? null;

            if (! $availableRangeTime || ($availableRangeTime['status'] ?? null) != 1) {
                ++$i;
                continue;
            }

            if (! empty($preferredTimeToCall)) {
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

            $endRange = (clone $now)->setHour($availableRangeTime['end'])->endOfHour();
            if ($endRange->isPast()) {
                ++$i;
                continue;
            }

            $startRange = $now->setHour($availableRangeTime['start'])->startOfHour();
            if ($startRange->isPast()) {
                $startRange = now()->addHours($this->propagationDelay())->startOfHour();
            }

            if ($startRange > $endRange) {
                ++$i;
                continue;
            }

            return new DateRange($startRange, $endRange);
        }

        throw new RuntimeException('Available date range not found!');
    }

    /**
     * @return string|null
     */
    protected function getPreferredTimeToCall(): ?string
    {
        if (! isset($this->task->payload['timeToCall']) || empty($this->task->payload['timeToCall'])) {
            return null;
        }

        if ($this->task->workflow->isTimeToCallOutOfRange($this->task->payload['timeToCall'])) {
            return null;
        }

        return $this->task->payload['timeToCall'];
    }

    /**
     * @param  User  $referTo
     * @param  Carbon  $nextFollowupDate
     * @return bool
     */
    protected function referToFollower(User $referTo, Carbon $nextFollowupDate): bool
    {
        $preferredTimeToCall = $this->getPreferredTimeToCall();
        if (! empty($preferredTimeToCall)) {
            $preferredTimeToCall = str_replace('-', ' الی ', $preferredTimeToCall);
            $preferredTimeToCall = sprintf('ساعت ترجیحی تماس با کاربر %s می باشد.', $preferredTimeToCall).'<br />';
        }

        $followupDTO = (new FollowupDTO(FollowupType::Refer))
            ->setResult($preferredTimeToCall.sprintf(
                'تسک مورد نظر توسط سیستم توزیع به %s ارجاع داده شد.',
                $referTo->display_name
            ))
            ->setNextFollowupDate($nextFollowupDate)
            ->setReferToId($referTo->id);
        $followup = $this->task->prepareFollowup($followupDTO);
        $followup->save();
        $this->task->owner_id = $referTo->id;

        return $this->task->save();
    }

    public function findLastFollower(DateRange $dateRange): ?User
    {
        /** @var Followup $followup */
        $followup = Followup::query()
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
            ->whereBetween('created_at', $dateRange->toArray())
            ->orderByDesc('created_at')->first();

        return $followup?->task?->owner;
    }

    public function propagationDelay(): int
    {
        return $this->distributionPlan['propagation_delay'] ?? 0;
    }
}
