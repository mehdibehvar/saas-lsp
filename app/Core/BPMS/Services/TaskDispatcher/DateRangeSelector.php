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

namespace App\Core\BPMS\Services\TaskDispatcher;

use App\Core\BPMS\DTOs\DateRange;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class DateRangeSelector
{
    private const MAX_TASK_IN_ONE_HOUR = 7;

    private array $distributionPlan;

    public function __construct(array $distributionPlan)
    {
        $this->distributionPlan = $distributionPlan;
    }

    public function availableDateRange(?Carbon $startAt = null): DateRange
    {
        $now     = $startAt ?? now();
        $counter = 0;

        while ($counter < 7) {
            $day       = (0 !== $counter) ? $now->copy()->addDay() : $now->copy();
            $rangeTime = $this->getAvailableRangeTimeForDay($day);

            if (!$this->isValidRangeTime($rangeTime)) {
                ++$counter;

                continue;
            }

            if ($this->applyPreferredTimeIfValid($rangeTime)) {
                $startRange = $this->calculateStartRange($now, (int) $rangeTime['start']);

                if ($this->isValidRange($startRange, $day->copy()->setHour($rangeTime['end']))) {
                    return new DateRange($startRange, $day->copy()->setHour($rangeTime['end'])->startOfHour());
                }
            }

            ++$counter;
        }

        throw new \RuntimeException('Available date range not found!');
    }

    public function availableHours(DateRange $dateRange): array
    {
        $hours      = [];
        $startRange = clone $dateRange->start;
        $endRange   = clone $dateRange->end;
        if ($startRange->isToday() && $startRange < now()->addHours($this->propagationDelay())) {
            $startRange = now()->addHours($this->propagationDelay());
        }
        while ($startRange->addMinute() <= $endRange) {
            $hours[] = $startRange->format('H');
            $startRange->addHour();
        }

        return array_map('intval', $hours);
    }

    public function isSelectedHoursFull(array $availableHours, array $followerHourMap): bool
    {
        foreach ($availableHours as $hour) {
            if (!isset($followerHourMap[$hour]) || $followerHourMap[$hour] < self::MAX_TASK_IN_ONE_HOUR) {
                return false;
            }
        }

        return true;
    }

    public function getFollowerMostIdleMinute(array $followerMinuteMap): int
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

    public function getPreferredTimeToCall(): string
    {
        if (empty($this->task->payload->timeToCall)) {
            return '';
        }

        if ($this->task->workflow->isTimeToCallOutOfRange($this->task->payload->timeToCall)) {
            return '';
        }

        return $this->task->payload->timeToCall;
    }

    private function applyPreferredTimeIfValid(array &$rangeTime): bool
    {
        $preferredTimeToCall = $this->getPreferredTimeToCall();
        if (empty($preferredTimeToCall)) {
            return true;
        }

        list($start, $end) = explode('-', $preferredTimeToCall);

        if ($preferredTimeToCall['end'] < $rangeTime['start'] || $preferredTimeToCall['start'] > $rangeTime['end']) {
            return false;
        }

        $rangeTime['start'] = max($rangeTime['start'], $start);
        $rangeTime['end']   = min($rangeTime['end'], $end);

        return true;
    }

    private function calculateStartRange(Carbon $now, int $start): Carbon
    {
        $startRange = $now->setHour($start)->startOfHour();
        if ($startRange->subHours($this->propagationDelay())->isPast()) {
            return now()->addHours($this->propagationDelay())->startOfHour();
        }

        return $startRange;
    }

    private function availableMinutes(): array
    {
        $minutes = [];
        $step    = 60 / self::MAX_TASK_IN_ONE_HOUR;
        $counter = $step;
        while ($counter <= 60) {
            $minutes[] = (int) $counter;
            $counter += $step;
        }

        return $minutes;
    }

    private function propagationDelay(): int
    {
        return (int) ($this->distributionPlan['propagation_delay'] ?? 0);
    }

    private function isValidRangeTime(array $rangeTime): bool
    {
        if (empty($rangeTime)) {
            return false;
        }

        $rangeTimeStatus = (int) ($rangeTime['status'] ?? 0);

        return 1 === $rangeTimeStatus;
    }

    private function getAvailableRangeTimeForDay(Carbon $day): array
    {
        $dayName = strtolower($day->format('l'));

        return $this->distributionPlan['hours'][$dayName] ?? [];
    }

    private function isValidRange(Carbon $startRange, Carbon $endRange): bool
    {
        if ($endRange->isPast()) {
            return false;
        }

        return $endRange >= $startRange;
    }
}
