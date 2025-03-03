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

namespace App\Transformers;

use Carbon\Carbon;
use League\Fractal\Resource\Collection;

class DateTimeTransformer extends BaseTransformer
{
    public string $main;
    public string $default;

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
    public string $enDiffForHuman;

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
        $englishDate = $date->copy()->locale('en');

        $this->main      = (string) $date;
        $this->default   = $date->format('Y-m-d');
        $this->short     = $date->format('y-m-d');
        $this->long      = $date->format('امروز d, M ماه سال Y');
        $this->year      = (int) $date->format('Y');
        $this->month     = (int) $date->format('m');
        $this->monthName = $date->format('M');
        $this->day       = (int) $date->format('d');
        $this->timestamp = (int) $date->getTimestamp();

        $now                  = Carbon::now();
        $this->diffInMin      = (int) $date->diffInMinutes($now);
        $this->diffInHour     = (int) $date->diffInHours($now);
        $this->diffInDay      = (int) $date->diffInDays($now);
        $this->diffForHuman   = $date->diffForHumans($now);
        $this->enDiffForHuman = $englishDate->diffForHumans();
        $this->timezone       = $date->tzName;

        return [
            'main'              => $this->main,
            'default'           => $this->default,
            'short'             => $this->short, //Deprecated
            'long'              => $this->long, //Deprecated
            'en_long'           => $englishDate->format('F j, Y H:i'), //Deprecated
            'year'              => $this->year, //Deprecated
            'month'             => $this->month, //Deprecated
            'month_name'        => $this->monthName, //Deprecated
            'day'               => $this->day, //Deprecated
            'timestamp'         => $this->timestamp,
            'diff_in_min'       => $this->diffInMin, //Deprecated
            'diff_in_hour'      => $this->diffInHour, //Deprecated
            'diff_in_day'       => $this->diffInDay, //Deprecated
            'diff_for_human'    => $this->diffForHuman, //Deprecated
            'timezone'          => $this->timezone, //Deprecated
            'jalali'         => [
                'main'           => $jalaliDate->format('Y/n/j H:i:s'), //Deprecated
                'short'          => $jalaliDate->format('Y/n/j'), //Deprecated
                'long'           => $jalaliDate->format('امروز %d, %B ماه سال %Y'), //Deprecated
                'year'           => $jalaliDate->year, //Deprecated
                'month'          => $jalaliDate->month, //Deprecated
                'month_name'     => $jalaliDate->format('%B'), //Deprecated
                'day'            => $jalaliDate->day, //Deprecated
                'diff_in_min'    => $jalaliDate->diffMinutes(), //Deprecated
                'diff_in_hour'   => $jalaliDate->diffHours(), //Deprecated
                'diff_in_day'    => $jalaliDate->diffDays(), //Deprecated
                'diff_for_human' => $jalaliDate->formatDifference(), //Deprecated
                'human'          => $jalaliDate->format('%d %B %Y'), //Deprecated
                'hour'           => $jalaliDate->format('H:i'), //Deprecated
                'timezone'       => $jalaliDate->timezone, //Deprecated
            ],
            'human'          => [
                'default'   => $jalaliDate->format('j %B Y'),
                'short'     => $jalaliDate->format('Y/n/j'),
                'long'      => $jalaliDate->format('j %B Y ساعت H:i'),
                'dayOfWeek' => $jalaliDate->format('%A'),
                'month'     => $jalaliDate->format('%B'),
                'year'      => $jalaliDate->year,
                'dayMonth'  => $jalaliDate->format('j %B'),
                'diff'      => $this->diffForHuman,
                'gregorian' => [
                    'default'   => $this->short,
                    'short'     => $this->short,
                    'long'      => $englishDate->format('F j, Y H:i'),
                    'dayOfWeek' => $englishDate->format('l'),
                    'month'     => $this->monthName,
                    'year'      => $this->year,
                    'diff'      => $this->enDiffForHuman,
                ]
            ]
        ];
    }
}
