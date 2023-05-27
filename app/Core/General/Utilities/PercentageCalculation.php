<?php

namespace App\Core\General\Utilities;

class PercentageCalculation
{
    public static function twoNumber($firstNum, $secondMum): int
    {
        return round(($firstNum / $secondMum) * 100);
    }
}
