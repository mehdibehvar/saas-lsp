<?php

declare(strict_types=1);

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
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use Illuminate\Support\Carbon;

class DateRangeFinder
{
    public function __construct(
        private readonly array $distributionPlan
    ) {
    }

    public function availableDateRange(?Carbon $startAt = null): DateRange
    {
        $now = $startAt ?? now();
        $counter = 0;

        while ($counter < 7) {
            $day = (0 !== $counter) ? $now->copy()->addDays($counter) : $now->copy();
            $rangeTime = $this->getAvailableRangeTimeForDay($day);

            if (! $this->isValidRangeTime($rangeTime)) {
                ++$counter;

                continue;
            }

            if ($this->applyPreferredTimeIfValid($rangeTime)) {
                $startRange = $this->calculateStartRange($day, (int) $rangeTime['start']);

                if ($this->isValidRange($startRange, $day->copy()->setHour($rangeTime['end']))) {
                    return new DateRange($startRange, $day->copy()
                        ->setHour($rangeTime['end'])
                        ->startOfHour());
                }
            }

            ++$counter;
        }

        throw DispatchException::availableDateRangeNotFound();
    }

    public function propagationDelay(): int
    {
        return (int) ($this->distributionPlan['propagation_delay'] ?? 0);
    }

    private function getPreferredTimeToCall(): string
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

        [$start, $end] = explode('-', $preferredTimeToCall);

        if ($preferredTimeToCall['end'] < $rangeTime['start'] || $preferredTimeToCall['start'] > $rangeTime['end']) {
            return false;
        }

        $rangeTime['start'] = max($rangeTime['start'], $start);
        $rangeTime['end'] = min($rangeTime['end'], $end);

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
