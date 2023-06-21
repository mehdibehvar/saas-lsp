<?php

namespace App\Core\General\Utilities;

class PercentageCalculation
{
    public static function twoNumber($firstNum, $secondMum): int
    {
        if ($firstNum == 0 and $secondMum == 0) {
            return 0;
        }
        return round(($firstNum / $secondMum) * 100);
    }
}
