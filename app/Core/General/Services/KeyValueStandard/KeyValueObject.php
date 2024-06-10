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

namespace App\Core\General\Services\KeyValueStandard;

class KeyValueObject
{
    public function __construct(
        public array|string $data
    ) {
        $this->data = $this->toArray();
    }

    public function toArray()
    {
        if (\is_array($this->data)) {
            return $this->data;
        }

        $data = json_decode($this->data);
        if (JSON_ERROR_NONE === json_last_error()) {
            return $data;
        }

        return $this->deserialize();
    }

    public function deserialize()
    {
        return KeyValueHelper::deserialize($this->data);
    }

    public function serialize()
    {
        return KeyValueHelper::serialize($this->data);
    }

    public function get(mixed $key, mixed $default = null): mixed
    {
        if (\is_string($this->data)) {
            $this->data = $this->toArray();
        }

        return $this->data[$key] ?? $default;
    }

    public function add(mixed $key, mixed $value): self
    {
        if (\is_string($this->data)) {
            $this->data = $this->toArray();
        }

        $this->data[$key] = $value;

        return $this;
    }
}
