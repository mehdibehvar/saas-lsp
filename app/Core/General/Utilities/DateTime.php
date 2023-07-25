<?php

namespace App\Core\General\Utilities;

use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Support\Carbon;

class DateTime
{
    public static function toPersianDate(Carbon|string $datetime, string $format = "%d %B %Y، H:i"): string
    {
        return verta($datetime)->format($format);
    }

    public static function toJalaliWithPersianNumber(string $date): string
    {
        $createdAtInPersian = verta($date);
        $day = Lang::toPersian($createdAtInPersian->format('%d'));
        $month = $createdAtInPersian->format('%B');
        $year = Lang::toPersian($createdAtInPersian->format('%Y'));

        return sprintf("%s %s %s", $day, $month, $year);
    }

    public static function jalaliToGregorian(string $date, string $demeter = '/')
    {
        return Verta::parse($date)->datetime();
    }
}
