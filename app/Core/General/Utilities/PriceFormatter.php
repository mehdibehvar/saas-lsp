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
    public static function normal(float|int|string $amount, string $format = '%.1f %s'): string
    {
        if (!is_numeric($amount)) {
            throw new \InvalidArgumentException('The toman param is invalid!');
        }

        return self::format((int) $amount, $format, [
            1_000_000_000_000 => 'هزار میلیارد تومان',
            1_000_000_000     => 'میلیارد تومان',
            1_000_000         => 'میلیون تومان',
            1_000             => 'هزار تومان',
            1                 => 'تومان',
        ]);
    }

    public static function summary(float|int|string $amount, string $format = '%.1f %s'): string
    {
        if (!is_numeric($amount)) {
            throw new \InvalidArgumentException('The toman param is invalid!');
        }

        return self::format((int) $amount, $format, [
            1_000_000_000_000 => 'ه.م.ت',
            1_000_000_000     => 'میلیارد.ت',
            1_000_000         => 'م.ت',
            1_000             => 'ه.ت',
            1                 => 'ت',
        ]);
    }

    private static function format(float|int $amount, string $format, array $formats): string
    {
        list($digit, $label, $precision) = self::getDigitAndLabel($amount, $formats);

        if ($precision > 1) {
            $format = "%.{$precision}f %s";
        }
        if (floor($digit) === $digit || 0 === $digit) {
            $format = preg_replace('/(%)(.*?)(f)/', '%d', $format);
        }

        return sprintf($format, $digit, $label);
    }

    private static function getDigitAndLabel(float|int $amount, array $formats): array
    {
        $digit = 0;
        $label = '';

        $precision = 1;
        foreach ($formats as $threshold => $label) {
            if ($amount >= $threshold) {
                $precisionByAmount = (int) log10($amount / 10_000_000);
                $precision         = $precisionByAmount > 0 ? $precisionByAmount : $precision;
                $digit             = round($amount / $threshold, $precision);

                break;
            }
        }

        return [$digit, $label, $precision];
    }
}
