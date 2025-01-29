<?php

namespace App\Collections;

use App\Exceptions\StatsException;
use App\ValueObjects\Stat;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class StatsCollection extends Collection implements Arrayable
{
    private static ?StatsCollection $instance = null;
    private function __construct(){}
    private function __clone(){}

    public static function getInstance(): StatsCollection
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function toArray(): array
    {
        $result = [];

        foreach ($this->all() as $stat) {
            $result[$stat->getKey()] = [
                'id'    => $stat->getId(),
                'title' => $stat->getKey(),
                'value' => $stat->getValue(),
                'icon'  => $stat->getIcon()
            ];
        }

        return $result;
    }

    /**
     * @throws StatsException
     */
    public function add($item): void
    {
        if (!$item instanceof Stat) throw StatsException::invalidStatType(gettype($item));

        if ($this->has(key: $item->getKey())) throw StatsException::duplicateStatKey($item->getKey());

        $this->items[$item->getKey()] = $item;
    }
}
