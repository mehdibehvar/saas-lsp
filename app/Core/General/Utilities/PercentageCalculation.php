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
        if (is_null($this->part) or is_null($this->whole)) {
            throw new \InvalidArgumentException('Part and whole numbers are required');
        }

        if (($this->part == 0 and $this->whole == 0) or ($this->whole == 0)) {
            return 0;
        }

        $percentage = ($this->part / $this->whole) * 100;

        return (round($percentage) > 100) ? 100 : $percentage;
    }
}
