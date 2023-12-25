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

class ByteConverter
{
    public const UNITS = ['B', 'KB', 'MB', 'GB', 'TB'];

    public const PERSIAN_UNITS = ['بایت', 'کیلوبایت', 'مگابایت', 'گیگابایت', 'ترابایت'];

    public static function toReadable($bytes, $decimals = 2): array
    {
        list($value, $unit) = self::calculateSize($bytes, $decimals);

        return [
            'unit' => self::PERSIAN_UNITS[$unit],
            'size' => Lang::toPersian($value),
        ];
    }

    private static function calculateSize($bytes, $decimals): array
    {
        $selectedUnit   = 0;
        $formattedValue = $bytes;

        if ($bytes >= 1024) {
            list($formattedValue, $selectedUnit) = self::calculateUnit($bytes, $decimals);
        }

        return [$formattedValue, $selectedUnit];
    }

    private static function calculateUnit($bytes, $decimals): array
    {
        $kilobytes = $bytes     / 1024;
        $megabytes = $kilobytes / 1024;

        $selectedUnit = 0;
        $unitCount    = \count(self::UNITS);

        for (; $kilobytes >= 1024 && $selectedUnit < $unitCount - 1; ++$selectedUnit) {
            $kilobytes /= 1024;
            $megabytes /= 1024;
        }

        $formattedValue = 1 === $selectedUnit ? round($kilobytes, $decimals) : round($megabytes, $decimals);

        return [$formattedValue, $selectedUnit];
    }
}
