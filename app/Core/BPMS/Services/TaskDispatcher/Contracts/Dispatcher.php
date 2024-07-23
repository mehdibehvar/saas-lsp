<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Services\TaskDispatcher\Contracts;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Mappers\FollowupMapper;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DateRangeSelector;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

abstract class Dispatcher
{
    private const MINUTE = 'i';

    private const HOUR = 'H';

    protected DateRangeSelector $dateRangeSelector;

    public function __construct(
        protected Task $task,
        protected array $distributionPlan
    ) {
        $this->dateRangeSelector = new DateRangeSelector($this->distributionPlan);
    }

    abstract public function dispatch(): bool;

    public function findLastFollower(DateRange $dateRange): ?User
    {
        /** @var Followup $followup */
        $followup = Followup::query()
            ->where('type', '=', [FollowupType::Followup->value])
            ->whereIn('created_by', $this->distributionPlan['owner_candidates'])
            ->whereHas('task', function (Builder $query): void {
                $query
                    ->where('owner_id', '!=', $this->task->owner_id)
                    ->where(function (Builder $query): void {
                        $query
                            ->orWhere(function (Builder $query): void {
                                $query->whereNotNull('user_id')
                                    ->where('user_id', '=', $this->task->user_id)
                                ;
                            })
                            ->orWhere(function (Builder $query): void {
                                $query->whereNotNull('mobile')
                                    ->where('mobile', '=', $this->task->mobile)
                                ;
                            })
                            ->orWhere(function (Builder $query): void {
                                $query->whereNotNull('email')
                                    ->where('email', '=', $this->task->email)
                                ;
                            })
                        ;
                    })
                ;
            })
            ->whereBetween('created_at', $dateRange->toArray())
            ->orderByDesc('created_at')->first()
        ;

        return $followup?->task?->owner;
    }

    protected function diagnosisOfTheNextFollowUpDate(DateRange $dateRange, int $followerId): Carbon
    {
        $availableHours  = $this->dateRangeSelector->availableHours($dateRange);
        $followerHourMap = $this->followerTasksMap($followerId, $dateRange, self::HOUR);

        if ($this->dateRangeSelector->isSelectedHoursFull($availableHours, $followerHourMap)) {
            $dateRange = $this->dateRangeSelector->availableDateRange(
                $dateRange->start->addDay()->startOfDay()
            );

            return $this->diagnosisOfTheNextFollowUpDate($dateRange, $followerId);
        }
        $hour              = $this->getFollowerMostIdleHour($availableHours, $followerHourMap);
        $followerMinuteMap = $this->followerTasksMap($followerId, $dateRange, self::MINUTE);
        $minute            = $this->dateRangeSelector->getFollowerMostIdleMinute($followerMinuteMap);

        return $dateRange->start->setHour($hour)->setMinute($minute)->startOfMinute();
    }

    protected function getFollowerMostIdleHour(array $availableHours, array $followerHourMap): int
    {
        foreach ($availableHours as $hour) {
            if (!isset($followerHourMap[$hour])) {
                return $hour;
            }
        }

        return (int) array_key_first($followerHourMap);
    }

    protected function followerTasksMap(int $followerId, DateRange $dateRange, string $groupBy): array
    {
        /** @var Collection<Task> $followerTasks */
        $followerTasks = Task::query()
            ->where('owner_id', '=', $followerId)
            ->whereHas('workflow', static function (Builder $query): void {
                $query->whereIn('type', [WorkflowType::Crm, WorkflowType::Sale]);
            })
            ->onDateRange($dateRange)
            ->select(['next_followup_date'])
            ->get()
        ;

        if ($followerTasks->isEmpty()) {
            return [];
        }

        $map = $followerTasks
            ->groupBy(static function ($item) use ($groupBy) {
                return (int) date($groupBy, $item->next_followup_date->timestamp);
            })
            ->map(static function ($item) {
                return $item->count();
            })
            ->toArray()
        ;
        asort($map);

        return $map;
    }

    /**
     * @return ?User
     *
     * We need to find the employee who has the least number of tasks
     * These tasks should include delayed tasks
     */
    protected function findMostIdleFollower(DateRange $dateRange, ?array $availableOwnerIds = null): ?User
    {
        $users = User::query()
            ->select(['id', 'display_name'])
            ->withCount([
                'tasksToFollow as incoming_tasks_count' => static function (Builder $query) use ($dateRange): void {
                    $newDateRange = new DateRange(now(), $dateRange->end);
                    $query
                        ->whereHas('state', static function (Builder $query): void {
                            $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
                        })
                        ->onDateRange($newDateRange)
                    ;
                },
            ])
            ->withCount([
                'tasksToFollow as delayed_tasks_count' => static function (Builder $query): void {
                    // To include delayed tasks
                    $query
                        ->whereHas('state', static function (Builder $query): void {
                            $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
                        })
                        ->lessThanDate(now())
                    ;
                },
            ])
            ->whereIn('id', $availableOwnerIds ?? $this->distributionPlan['owner_candidates'])
            ->get()
        ;

        $users->each(static function ($user): void {
            // Applying the penalty factor for delayed tasks.
            $user->count_tasks_to_follow = ($user->delayed_tasks_count * setting('delayed_task_penalty_factor', 2))
                + $user->incoming_tasks_count;
        });

        return $users->sortBy('count_tasks_to_follow')->first();
    }

    protected function referToFollower(User $referTo, Carbon $nextFollowupDate): bool
    {
        $preferredTimeToCall = $this->dateRangeSelector->getPreferredTimeToCall();
        if (!empty($preferredTimeToCall)) {
            $preferredTimeToCall = str_replace('-', ' الی ', $preferredTimeToCall);
            $preferredTimeToCall = sprintf('ساعت ترجیحی تماس با کاربر %s می باشد.', $preferredTimeToCall) . '<br />';
        }

        $followupDTO         = new FollowupDTO($this->task, FollowupType::Refer);
        $followupDTO->result = $preferredTimeToCall . sprintf(
            'تسک مورد نظر توسط سیستم توزیع به %s ارجاع داده شد.',
            $referTo->display_name
        );
        $followupDTO->nextFollowupDate = $nextFollowupDate;
        $followupDTO->referToId        = $referTo->id;
        $followup                      = FollowupMapper::entityMap(new Followup(), $followupDTO);
        $followup->save();

        $this->task->owner_id = $referTo->id;

        return $this->task->save();
    }
}
