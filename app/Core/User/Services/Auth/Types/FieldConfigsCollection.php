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

namespace App\Core\User\Services\Auth\Types;

use Illuminate\Support\Collection;

class FieldConfigsCollection extends Collection
{
    public function offsetSet($key, $value): void
    {
        if (!$value instanceof AuthFieldConfig) {
            throw new \InvalidArgumentException('Value must be an instance of AuthFieldConfig, but ' . \gettype($value));
        }
        parent::offsetSet($key, $value);
    }

    public function offsetGet($key): ?AuthFieldConfig
    {
        return parent::offsetGet($key);
    }

    public function put($key, $value): self
    {
        if (!$value instanceof AuthFieldConfig) {
            throw new \InvalidArgumentException('Value must be an instance of AuthFieldConfig, but ' . \gettype($value));
        }
        parent::put($key, $value);

        return $this;
    }
}
