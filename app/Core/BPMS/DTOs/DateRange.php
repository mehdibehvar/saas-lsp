<?php

namespace App\Core\BPMS\DTOs;

use Illuminate\Support\Carbon;

class DateRange
{
    public const DATE_SEPARATOR = '-';

    public function __construct(
        public Carbon $start,
        public Carbon $end
    )
    {
    }

    public function toArray()
    {
        return [$this->start, $this->end];
    }

    /**
     * construct name method
     */
    public static function custom(string $fromDate, string $toDate): self
    {
        return new self(
            Carbon::parse($fromDate)->startOfDay(),
            Carbon::parse($toDate)->endOfDay()
        );
    }

    /**
     * construct name method
     */
    public static function fromString(string $dateRange): self
    {
        [$start, $end] = explode(self::DATE_SEPARATOR, $dateRange);

        return new self(
            Carbon::parse($start),
            Carbon::parse($end)
        );
    }

    /**
     * Provide dateRanges data for workflow screen page.
     * These values are used in the url
     * Like this: /core/bpms/workflow/1/screen?date_range=20230914000000-20231015235959
     */
    public static function all(): array
    {
        return [
            implode(self::DATE_SEPARATOR, [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                now()->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های امروز',

            implode(self::DATE_SEPARATOR, [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                now()->addDay()->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های فردا',

            implode(self::DATE_SEPARATOR, [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                verta()->endWeek()->toCarbon()->format('YmdHis')
            ]) => 'تسک‌های هفته کنونی',

            implode(self::DATE_SEPARATOR, [
                now()->addDay()->startOfDay()->format('YmdHis'),
                now()->addDays(7)->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های هفت روز آینده',

            implode(self::DATE_SEPARATOR, [
                now()->addDay()->startOfDay()->format('YmdHis'),
                now()->addDays(30)->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های سی روز آینده',

            implode(self::DATE_SEPARATOR, [
                now()->subYears(77)->startOfYear()->format('YmdHis'),
                now()->subDays(7)->endOfDay()->format('YmdHis'),
                'delayed'
            ]) => 'تسک‌های بیش از 7 روز عقب افتاده',

            implode(self::DATE_SEPARATOR, [
                now()->subYears(77)->startOfYear()->format('YmdHis'),
                now()->subDays(30)->endOfDay()->format('YmdHis'),
                'delayed'
            ]) => 'تسک‌های بیش از 30 روز عقب افتاده',
        ];
    }
}
