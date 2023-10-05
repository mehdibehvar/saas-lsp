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

    public function calculate(): int
    {
        if ($this->part == 0 || $this->whole == 0) {
            return 0;
        }

        $percentage = ($this->part / $this->whole) * 100;

        if ($percentage < 1) {
            return 1;
        }

        return (floor($percentage) > 100) ? 100 : $percentage;
    }
}
