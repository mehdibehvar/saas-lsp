<?php

namespace Modules\Support\Entities\Casts;

use Illuminate\Contracts\Database\Eloquent\Castable;
use Modules\Support\Exceptions\RateException;

class Rate implements Castable
{
    private string $rate;

    public function __construct(int $rate)
    {
        if ($rate > 5 || $rate < 1) {
            throw RateException::invalidRateValue();
        }
        $this->rate = $rate;
    }

    public function __toString(): string
    {
        return $this->rate;
    }

    public static function castUsing(array $arguments)
    {
        return RateCast::class;
    }

    public function isGreaterThanOrEqual(int $rate): bool
    {
        return $this->rate >= $rate;
    }

    public function equals(Rate $other)
    {
        return $this->rate = $other->rate;
    }
}
