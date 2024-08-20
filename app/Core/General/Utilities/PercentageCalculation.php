<?php

namespace App\Core\General\Utilities;

class PercentageCalculation
{
    private int $part;
    private int $whole;

    public static function part($num): self
    {
        $percentageCalculation = new self();
        $percentageCalculation->part = $num;

        return $percentageCalculation;
    }

    public function whole($num): self
    {
        $this->whole = $num;

        return $this;
    }

    public function calculate(?int $precision = null): float
    {
        if ($this->part == 0 || $this->whole == 0) {
            return 0;
        }

        $percentage = ($this->part / $this->whole) * 100;

        if ($percentage < 1) {
            return 1;
        }
        if ($percentage > 100) {
            return 100;
        }

        return $precision ? round($percentage, $precision) : floor($percentage);
    }
}
