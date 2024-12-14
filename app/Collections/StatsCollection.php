<?php

namespace App\Collections;

use App\ValueObjects\Stat;
use Illuminate\Support\Collection;

class StatsCollection extends Collection
{
    public function __construct(array $items = [])
    {
        parent::__construct(array_map([$this, 'createStat'], array_keys($items), $items));
    }

    private function createStat(string $key, mixed $value): Stat
    {
        return new Stat($key, $value);
    }

    public function toArray(): array
    {
        $result = [];

        foreach ($this->all() as $stat) {
            $result[$stat->getKey()] = $stat->getValue();
        }

        return $result;
    }
}
