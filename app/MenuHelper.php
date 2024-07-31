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

namespace App;

class MenuHelper
{
    public static function arraysAreEqual(array $array1, array $array2): bool
    {
        self::sortArrayRecursive($array1);
        self::sortArrayRecursive($array2);

        return json_encode($array1) === json_encode($array2);
    }

    public static function hasMinAccess(string $minAccess, string $module): bool
    {
        return has_min_access($minAccess, $module);
    }

    private static function sortArrayRecursive(array &$array): void
    {
        foreach ($array as &$value) {
            if (\is_array($value)) {
                self::sortArrayRecursive($value);
            }
        }
        ksort($array);
    }
}
