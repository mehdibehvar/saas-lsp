<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Collections;

use App\Exceptions\StatsException;
use App\ValueObjects\Stat;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class StatsCollection extends Collection implements Arrayable
{
    private static ?StatsCollection $instance = null;

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public static function getInstance(): self
    {
        if (null === self::$instance) {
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
                'icon'  => $stat->getIcon(),
            ];
        }

        return $result;
    }

    /**
     * @param mixed $item
     *
     * @throws StatsException
     */
    public function add($item): void
    {
        if (!$item instanceof Stat) {
            throw StatsException::invalidStatType(\gettype($item));
        }

        if ($this->has(key: $item->getKey())) {
            throw StatsException::duplicateStatKey($item->getKey());
        }

        $this->items[$item->getKey()] = $item;
    }
}
