<?php

namespace App\Utilities;

use Illuminate\Support\Carbon;

class DateTime
{
    public static function toPersianDate(Carbon $datetime, string $format): string
    {
        return verta($datetime)->format($format);
    }

}
