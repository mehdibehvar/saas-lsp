<?php

namespace App\Modules\CMS\Utilities;

class HookStatsUtility
{
    public static function getColorConversionRate($conversionRate): string
    {
        return match (true) {
            $conversionRate < 10 => "danger",
            $conversionRate > 10 && $conversionRate <= 30 => "warning",
            $conversionRate > 30 && $conversionRate <= 50 => "primary",
            default => "success",
        };
    }
}
