<?php

namespace Modules\Support\Entities\Casts;

use InvalidArgumentException;
use Illuminate\Contracts\Database\Eloquent\Castable;

class Rate implements Castable
{
    private string $rate;

    public function __construct(int $rate)
    {
        if ($rate > 5 || $rate < 1) {
            throw new InvalidArgumentException();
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
