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

namespace App\Core\General\Utilities;

use App\Core\General\DTOs\Byte;

class ByteConverter
{
    public static function toReadable(float|int $bytes, int $decimals = 2): Byte
    {
        list($value, $unit) = self::calculator($bytes, $decimals);

        return new Byte($unit, $value);
    }

    private static function calculator(float|int $bytes, int $decimals): array
    {
        $selectedUnit = 0;
        if ($bytes < 1024) {
            return [$bytes, $selectedUnit];
        }

        ++$selectedUnit;
        $kilobytes = $bytes / 1024;
        $unitCount = \count(Byte::UNITS);
        for (; $kilobytes >= 1024 && $selectedUnit < $unitCount - 1; ++$selectedUnit) {
            $kilobytes /= 1024;
        }

        $formattedValue = round($kilobytes, $decimals);

        return [$formattedValue, $selectedUnit];
    }
}
