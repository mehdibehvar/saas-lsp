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

namespace App\Core\Media\Enums;

enum MediaConversionEnum: string
{
    case THUMBNAILS       = 'thumbnails';
    case SMALL_THUMBNAIL  = 'small_thumbnail';
    case MEDIUM_THUMBNAIL = 'medium_thumbnail';
    case LARGE_THUMBNAIL  = 'large_thumbnail';
    case ORIGINAL  = 'original';

    public static function getValues(): array
    {
        return collect(self::cases())->map(static fn ($case) => $case->value)->toArray();
    }
}
