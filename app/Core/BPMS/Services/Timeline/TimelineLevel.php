<?php

namespace App\Core\BPMS\Services\Timeline;

use App\Core\BPMS\DTOs\DateRange;

enum TimelineLevel: string
{
    case All = 'all';
    case CurrentMonth = 'current_month';
    case CurrentWeek = 'current_week';
    case Tomorrow = 'tomorrow';
    case Today = 'today';
    case Delayed = 'delayed';

    public function toPersian(): string
    {
        return match ($this) {
            self::Delayed => 'عقب افتاده',
            self::Today => 'امروز',
            self::Tomorrow => 'فردا',
            self::CurrentWeek => 'هفته',
            self::CurrentMonth => 'ماه',
            self::All => 'همه',
        };
    }

    public function dateRange(): ?DateRange
    {
        return match ($this) {
            self::Today => new DateRange(
                now()->startOfDay(),
                now()->endOfDay()
            ),
            self::Tomorrow => new DateRange(
                now()->addDay()->startOfDay(),
                now()->addDay()->endOfDay()
            ),
            /*
             * We Should not used `verta()->startWeek()` for start range
             * Because we don't need delayed tasks at this level.
             */
            self::CurrentWeek => new DateRange(
                now(),
                verta()->endWeek()->toCarbon()
            ),
            /*
             * We Should not used `verta()->startMonth()` for start range
             * Because we don't need delayed tasks at this level.
             */
            self::CurrentMonth => new DateRange(
                verta()->endWeek()->toCarbon(),
                verta()->endMonth()->toCarbon()
            ),
            self::All, self::Delayed => null,
        };
    }

    public function isDelayed(): bool
    {
        return $this == self::Delayed;
    }
}
