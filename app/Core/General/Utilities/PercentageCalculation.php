<?php

namespace App\Core\General\Utilities;

class PercentageCalculation
{
    public static function twoNumber($part, $whole): int
    {
        if (($part == 0 and $whole == 0) or ($whole == 0)) {
            return 0;
        }

        $percentage = ($part / $whole) * 100;

        return (round($percentage) > 100) ? 100 : $percentage;
    }
}
