<?php

namespace App\Collections;

use App\ValueObjects\Stat;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use RuntimeException;

class StatsCollection extends Collection implements Arrayable
{
    private static ?StatsCollection $instance = null;

    public static function getInstance(): StatsCollection
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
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

    public function add($item): void
    {
        if (!$item instanceof Stat) {
            throw new InvalidArgumentException("The item must be an instance of Stat.");
        }

        if ($this->has($item->getKey())) {
            throw new RuntimeException("Duplicate keys found in stats: {$item->getKey()}");
        }

        $this->items[$item->getKey()] = $item;
    }
}
