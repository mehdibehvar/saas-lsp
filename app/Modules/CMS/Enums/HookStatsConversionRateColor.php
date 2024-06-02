<?php

namespace App\Modules\CMS\Enums;

use Barryvdh\Debugbar\Facades\Debugbar;

enum HookStatsConversionRateColor: int
{
    case Ten = 10;
    case Thirty = 30;
    case Fifty = 50;


    public static function getCssClass(int $conversionRate): string
    {
        return match (true) {
            $conversionRate < self::Ten->value => "danger",
            $conversionRate > self::Ten->value && $conversionRate <= self::Thirty->value => "warning",
            $conversionRate > self::Thirty->value && $conversionRate <= self::Fifty->value => "primary",
            default => "success"
        };
    }
}
