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

namespace App\Transformers;

use Carbon\Carbon;
use League\Fractal\Resource\Collection;

class DateTimeTransformer extends BaseTransformer
{
    public string $main;

    public string $short;

    public string $long;

    public int $year;

    public int $month;

    public string $monthName;

    public int $day;

    public int $diffInMin;

    public int $diffInHour;

    public int $diffInDay;

    public string $diffForHuman;

    public string $timezone;

    public int $timestamp;

    public function transform($date): array|Collection
    {
        if (\is_string($date)) {
            $date = Carbon::parse($date);
        }
        if (!$date instanceof Carbon) {
            throw new \Exception('Invalid data type `' . \gettype($date) . '` in ' . __CLASS__ . ' transform method');
        }

        $jalaliDate = verta($date);

        $this->main      = (string) $date;
        $this->short     = $date->format('y-m-d');
        $this->long      = $date->format('امروز d, M ماه سال Y');
        $this->year      = (int) $date->format('Y');
        $this->month     = (int) $date->format('m');
        $this->monthName = $date->format('M');
        $this->day       = (int) $date->format('d');
        $this->timestamp = (int) $date->getTimestamp();

        $now                = Carbon::now();
        $this->diffInMin    = (int) $date->diffInMinutes($now);
        $this->diffInHour   = (int) $date->diffInHours($now);
        $this->diffInDay    = (int) $date->diffInDays($now);
        $this->diffForHuman = $date->diffForHumans($now);
        $this->timezone     = $date->tzName;

        return [
            'main'           => $this->main,
            'short'          => $this->short,
            'long'           => $this->long,
            'year'           => $this->year,
            'month'          => $this->month,
            'month_name'     => $this->monthName,
            'day'            => $this->day,
            'timestamp'      => $this->timestamp,
            'diff_in_min'    => $this->diffInMin,
            'diff_in_hour'   => $this->diffInHour,
            'diff_in_day'    => $this->diffInDay,
            'diff_for_human' => $this->diffForHuman,
            'timezone'       => $this->timezone,
            'jalali'         => [
                'main'           => $jalaliDate->format('Y/n/j H:i:s'),
                'short'          => $jalaliDate->format('Y/n/j'),
                'long'           => $jalaliDate->format('امروز %d, %B ماه سال %Y'),
                'year'           => $jalaliDate->year,
                'month'          => $jalaliDate->month,
                'month_name'     => $jalaliDate->format('%B'),
                'day'            => $jalaliDate->day,
                'diff_in_min'    => $jalaliDate->diffMinutes(),
                'diff_in_hour'   => $jalaliDate->diffHours(),
                'diff_in_day'    => $jalaliDate->diffDays(),
                'diff_for_human' => $jalaliDate->formatDifference(),
                'human'          => $jalaliDate->format('%d %B %Y'),
                'hour'           => $jalaliDate->format('H:i'),
                'timezone'       => $jalaliDate->timezone,
            ],
        ];
    }
}
