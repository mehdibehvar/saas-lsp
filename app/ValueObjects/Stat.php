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

namespace App\ValueObjects;

use App\Exceptions\StatsException;

class Stat
{
    public const DEFAULT_ICON = 'si-gear';

    private const ALLOWED_TYPES = ['string', 'integer', 'bool', 'array'];

    private const DISALLOWED_TYPES = ['object'];

    private string $key;

    private mixed $value;

    private ?string $icon;

    /**
     * @throws StatsException
     */
    public function __construct(string $key, mixed $value, ?string $icon = null)
    {
        $this->validateValueType($value);

        $this->key   = $key;
        $this->value = $value;
        $this->icon  = $icon ?? self::DEFAULT_ICON;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function getId(): string
    {
        return md5($this->key);
    }

    /**
     * @throws StatsException
     */
    private function validateValueType(mixed $value): void
    {
        $type = \gettype($value);

        if (\in_array($type, self::DISALLOWED_TYPES, true)) {
            throw StatsException::invalidStatType($type);
        }

        if (!\in_array($type, self::ALLOWED_TYPES, true)) {
            throw StatsException::invalidStatType($type);
        }
    }
}
