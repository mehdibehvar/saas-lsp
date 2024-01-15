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

class PriceFormatter
{
    public static function normal(int|float|string $amount, string $format = '%.1f %s'): string
    {
        if (!is_numeric($amount)) {
            throw new \InvalidArgumentException('The toman param is invalid!');
        }

        return self::format((int)$amount, $format, [
            1000000000000 => 'هزار میلیارد تومان',
            1000000000    => 'میلیارد تومان',
            1000000       => 'میلیون تومان',
            1000          => 'هزار تومان',
            1             => 'تومان',
        ]);
    }

    public static function summary(int|float|string $amount, string $format = '%.1f %s'): string
    {
        if (!is_numeric($amount)) {
            throw new \InvalidArgumentException('The toman param is invalid!');
        }

        return self::format((int)$amount, $format, [
            1000000000000 => 'ه.م.ت',
            1000000000    => 'میلیارد.ت',
            1000000       => 'م.ت',
            1000          => 'ه.ت',
            1             => 'ت',
        ]);
    }

    private static function format(int|float $amount, string $format, array $formats): string
    {
        list($digit, $label) = self::getDigitAndLabel($amount, $formats);

        if (floor($digit) === $digit || 0 === $digit) {
            $format = str_replace('%.1f', '%d', $format);
        }

        return sprintf($format, $digit, $label);
    }

    private static function getDigitAndLabel(int|float $amount, array $formats): array
    {
        $digit = 0;
        $label = '';

        foreach ($formats as $threshold => $label) {
            if ($amount >= $threshold) {
                $digit = round($amount / $threshold, 1);

                break;
            }
        }

        return [$digit, $label];
    }
}
