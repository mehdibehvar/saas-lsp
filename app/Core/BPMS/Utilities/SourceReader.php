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

namespace App\Core\BPMS\Utilities;

class SourceReader
{
    public static function extractTitle(?string $source): ?string
    {
        if (null === $source) {
            return null;
        }

        if (!str_contains($source, ':')) {
            return $source;
        }

        list($sourceKey, $sourceId) = explode(':', $source);

        if (str_contains($sourceKey, 'lms')) {
            return 'لندینگ دوره';
        }

        if (str_contains($sourceKey, 'sms')) {
            return 'کد پیامکی';
        }

        if (str_contains($sourceKey, 'cart')) {
            return 'سبد رها شده';
        }

        return $source;
    }

    public static function extractEntity(?string $source): array
    {
        if (null !== $source && str_contains($source, ':')) {
            [$type, $id] = explode(':', $source);

            return [$type, (int) $id];
        }

        return [null, null];
    }
}
