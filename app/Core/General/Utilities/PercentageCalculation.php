<?php

namespace App\Core\General\Utilities;

class PercentageCalculation
{
    public static function twoNumber($firstNum, $secondNum): int
    {
        if (($firstNum == 0 and $secondNum == 0) or ($secondNum == 0)) {
            return 0;
        }

        return round(($firstNum / $secondNum) * 100);
    }
}
