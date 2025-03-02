<?php

declare(strict_types=1);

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

use App\Contracts\BaseCustomCollection;
use App\Exceptions\StatsException;
use App\ValueObjects\Stat;
use Illuminate\Contracts\Support\Arrayable;

class StatsCollection extends BaseCustomCollection implements Arrayable
{
    private static ?StatsCollection $instance = null;

    private function __construct()
    {
        parent::__construct();
    }

    private function __clone()
    {
    }

    public static function getInstance(): self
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
                'id' => $stat->getId(),
                'title' => $stat->getKey(),
                'value' => $stat->getValue(),
                'icon' => $stat->getIcon(),
            ];
        }

        return $result;
    }

    /**
     * @throws StatsException
     */
    public function add($value): static
    {
        $this->validateItem($value);

        $exists = $this->first(function ($item) use ($value) {
            return $item->getKey() === $value->getKey();
        });

        if ($exists) {
            throw StatsException::duplicateStatKey($value->getKey());
        }

        $this->items[] = $value;

        return $this;
    }

    protected function setExpectedClass(): void
    {
        $this->expectedClass = Stat::class;
    }
}
