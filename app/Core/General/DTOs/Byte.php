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

namespace App\Core\General\DTOs;

use App\Core\General\Utilities\Lang;

class Byte
{
    public const UNITS = [
        'B',
        'KB',
        'MB',
        'GB',
        'TB',
    ];

    public const PERSIAN_UNITS = [
        'بایت',
        'کیلوبایت',
        'مگابایت',
        'گیگابایت',
        'ترابایت',
    ];

    public function __construct(
        private int $unit,
        private float|int $value
    ) {
    }

    public function getUnit(): string
    {
        return self::UNITS[$this->unit];
    }

    public function getValue(): float|int
    {
        return $this->value;
    }

    public function getPersianUnit(): string
    {
        return self::PERSIAN_UNITS[$this->unit];
    }

    public function getPersianValue(): string
    {
        return Lang::toPersian($this->getValue());
    }

    public function toReadableText(): string
    {
        return $this->getValue() . ' ' . $this->getUnit();
    }

    public function toPersianReadableText(): string
    {
        return $this->getPersianValue() . ' ' . $this->getPersianUnit();
    }
}
