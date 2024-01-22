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

class OrNull
{
    public static function intOrNull(null|int|string $input): ?int
    {
        if (!is_numeric($input)) {
            return null;
        }

        return (int) $input;
    }

    public static function stringOrNull(null|int|string $input): ?string
    {
        if (null === $input) {
            return null;
        }

        return (string) $input;
    }
}
