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

namespace App\Core\BPMS\Enums;

use App\Core\BPMS\DTOs\DateRange;

enum TaskDateRange: string
{
    case Today                        = 'today';
    case Tomorrow                     = 'tomorrow';
    case CurrentWeek                  = 'current_week';
    case NextSevenDays                = 'next_seven_days';
    case NextThirtyDay                = 'next_thirty_day';
    case DelayedForMoreThanSevenDays  = 'delayed_for_more_than_seven_days';
    case DelayedForMoreThanThirtyDays = 'delayed_for_more_than_thirty_days';

    public function toPersian()
    {
        return match ($this) {
            self::Today                        => 'تسک‌های امروز',
            self::Tomorrow                     => 'تسک‌های فردا',
            self::CurrentWeek                  => 'تسک‌های هفته کنونی',
            self::NextSevenDays                => 'تسک‌های هفت روز آینده',
            self::NextThirtyDay                => 'تسک‌های سی روز آینده',
            self::DelayedForMoreThanSevenDays  => 'تسک‌های بیش از 7 روز عقب افتاده',
            self::DelayedForMoreThanThirtyDays => 'تسک‌های بیش از 30 روز عقب افتاده',
        };
    }

    public function toString()
    {
        return match ($this) {
            self::Today => implode(DateRange::DATE_SEPARATOR, [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                now()->endOfDay()->format('YmdHis'),
            ]),
            self::Tomorrow => implode(DateRange::DATE_SEPARATOR, [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                now()->addDay()->endOfDay()->format('YmdHis'),
            ]),
            self::CurrentWeek => implode(DateRange::DATE_SEPARATOR, [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                verta()->endWeek()->toCarbon()->format('YmdHis'),
            ]),
            self::NextSevenDays => implode(DateRange::DATE_SEPARATOR, [
                now()->subMonths(2)->startOfDay()->format('YmdHis'),
                now()->addDays(7)->endOfDay()->format('YmdHis'),
            ]),
            self::NextThirtyDay => implode(DateRange::DATE_SEPARATOR, [
                now()->subMonths(2)->startOfDay()->format('YmdHis'),
                now()->addDays(30)->endOfDay()->format('YmdHis'),
            ]),
            self::DelayedForMoreThanSevenDays => implode(DateRange::DATE_SEPARATOR, [
                now()->subYears(77)->startOfYear()->format('YmdHis'),
                now()->subDays(7)->endOfDay()->format('YmdHis'),
                'delayed',
            ]),
            self::DelayedForMoreThanThirtyDays => implode(DateRange::DATE_SEPARATOR, [
                now()->subYears(77)->startOfYear()->format('YmdHis'),
                now()->subDays(30)->endOfDay()->format('YmdHis'),
                'delayed',
            ]),
        };
    }

    /**
     * Provide dateRanges data for workflow screen page.
     * These values are used in the url
     * Like this: /core/bpms/workflow/1/screen?date_range=20230914000000-20231015235959.
     */
    public static function all(): array
    {
        return array_combine(
            array_map(static fn ($dateRange) => $dateRange->toString(), self::cases()),
            array_map(static fn ($dateRange) => $dateRange->toPersian(), self::cases()),
        );
    }
}
