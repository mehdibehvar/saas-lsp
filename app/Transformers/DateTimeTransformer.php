<?php

namespace App\Transformers;

use Carbon\Carbon;
use Exception;
use League\Fractal\Resource\Collection;

class DateTimeTransformer extends BaseTransformer {
    public string $main;
    public string $short;
    public string $long;
    public int $year;
    public int $month;
    public int $day;
    public int $diffInMin;
    public string $diffForHuman;
    public string $timezone;
    public int $timestamp;

    public function transform($date): array|Collection
    {
        if(is_string($date)) {
            $date = Carbon::parse($date);
        }
        if(!($date instanceof Carbon)) {
            throw new Exception('Invalid data type `'.gettype($date).'` in '. __CLASS__.' transform method');
        }

        $this->main = (string) $date;
        $this->short = $date->format('y-m-d');
        $this->long = $date->format('امروز d, M ماه سال Y');
        $this->year = (int) $date->format('Y');
        $this->month = (int) $date->format('m');
        $this->day = (int) $date->format('d');
        $this->day = (int) $date->format('d');
        $this->timestamp = (int) $date->getTimestamp();

        $now = Carbon::now();
        $this->diffInMin = (int) $date->diffInMinutes($now);
        $this->diffForHuman = $date->diffForHumans($now);
        $this->timezone = $date->tzName;

        return [
            'main' => $this->main,
            'short' => $this->short,
            'long' => $this->long,
            'year' => $this->year,
            'month' => $this->month,
            'day' => $this->day,
            'timestamp' => $this->timestamp,
            'diff_in_min' => $this->diffInMin,
            'diff_for_human' => $this->diffForHuman,
            'timezone' => $this->timezone,
        ];
    }
}
