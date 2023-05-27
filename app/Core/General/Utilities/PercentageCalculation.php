<?php

namespace App\Core\General\Utilities;

class PercentageCalculation
{
    public static function twoNumber($firstNum, $secondMum): int
    {
        $step1 = ($firstNum / $secondMum) * 100;
        return ($step1 / 1) * 100;
    }
}
