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

namespace App\Core\BPMS\Services\DistributionTask\DatetimeSelector;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\Criteria\OwnerTasksOnDateRange;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\User\Entities\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class MostIdleTimeFinder
{
    private const MINUTE = 'i';

    private const HOUR = 'H';

    public function __construct(
        private readonly TaskRepository $taskRepository,
        protected readonly DateRangeFinder $dateRangeSelector,
        private readonly int $maxHourlyTask = 0,
    ) {
    }

    /**
     * @throws DispatchException
     */
    public function find(User $owner, ?DateRange $dateRange = null): Carbon
    {
        $dateRange ??= $this->dateRangeSelector->availableDateRange();
        $availableHours     = $this->availableHours($dateRange);
        $tasksGroupedByHour = $this->getOwnerTasksMap($owner, $dateRange, self::HOUR);
        if ($this->isSelectedHoursFull($availableHours, $tasksGroupedByHour)) {
            $dateRange = $this->dateRangeSelector->availableDateRange(
                $dateRange->start->addDay()->startOfDay()
            );

            return $this->find($owner, $dateRange);
        }
        $hour              = $this->getFollowerMostIdleHour($availableHours, $tasksGroupedByHour);
        $followerMinuteMap = $this->getOwnerTasksMap($owner, $dateRange, self::MINUTE);
        $minute            = $this->getOwnerMostIdleMinute($followerMinuteMap);

        return $dateRange->start
            ->setHour($hour)
            ->setMinute($minute)
            ->startOfMinute()
        ;
    }

    private function availableMinutes(): array
    {
        $minutes         = [];
        $taskCountInHour = $this->maxHourlyTask > 0 ? $this->maxHourlyTask : 6;
        $step            = 60 / $taskCountInHour;
        $counter         = $step;
        while ($counter <= 60) {
            $minutes[] = (int) $counter;
            $counter += $step;
        }

        return $minutes;
    }

    private function availableHours(DateRange $dateRange): array
    {
        $hours      = [];
        $startRange = $dateRange->start->copy();
        $endRange   = $dateRange->end->copy();
        if ($startRange->isToday() && $startRange < now()->addHours($this->dateRangeSelector->propagationDelay())) {
            $startRange = now()->addHours($this->dateRangeSelector->propagationDelay());
        }

        do {
            $hours[] = $startRange->format('H');
            $startRange->addHour();
        } while ($startRange->addMinute() <= $endRange);

        return array_map('intval', $hours);
    }

    private function getFollowerMostIdleHour(array $availableHours, array $followerHourMap): int
    {
        foreach ($availableHours as $hour) {
            if (!isset($followerHourMap[$hour])) {
                return $hour;
            }
        }

        return (int) array_key_first($followerHourMap);
    }

    private function isSelectedHoursFull(array $availableHours, array $followerHourMap): bool
    {
        if ($this->maxHourlyTask <= 0) {
            return false;
        }

        foreach ($availableHours as $hour) {
            if (!isset($followerHourMap[$hour]) || $followerHourMap[$hour] < $this->maxHourlyTask) {
                return false;
            }
        }

        return true;
    }

    private function getOwnerTasksMap(User $owner, DateRange $dateRange, string $groupBy): array
    {
        $ownerTasks = $this->getOwnerTasks($owner, $dateRange);
        if ($ownerTasks->isEmpty()) {
            return [];
        }

        $map = $this->groupedTasks($ownerTasks, $groupBy);
        asort($map);

        return $map;
    }

    private function getOwnerTasks(User $owner, DateRange $dateRange): mixed
    {
        return $this->taskRepository
            ->newQuery()
            ->pushCriteria(
                resolve(OwnerTasksOnDateRange::class, compact('owner', 'dateRange'))
            )
            ->get(['next_followup_date'])
        ;
    }

    private function groupedTasks(mixed $ownerTasks, string $groupBy): array
    {
        return $ownerTasks
            ->groupBy(static function ($item) use ($groupBy) {
                return (int) date($groupBy, $item->next_followup_date->timestamp);
            })
            ->map(static function ($item) {
                return $item->count();
            })
            ->toArray()
        ;
    }

    private function getOwnerMostIdleMinute(array $followerMinuteMap): int
    {
        $availableMinute = $this->availableMinutes();
        if (empty($followerMinuteMap)) {
            // When the user has no tasks at this hour.
            return Arr::random($availableMinute);
        }

        foreach ($availableMinute as $minute) {
            if (!isset($followerMinuteMap[$minute])) {
                return $minute;
            }
        }

        return (int) array_key_first($followerMinuteMap);
    }
}
