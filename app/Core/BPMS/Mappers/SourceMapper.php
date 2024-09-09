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

namespace App\Core\BPMS\Mappers;

use App\Core\BPMS\DTOs\SourceDTO;

class SourceMapper
{
    public static function createDTO(
        ?string $title,
        string $description = '',
    ): ?SourceDTO {
        if (empty($title)) {
            return null;
        }

        $sourceData              = new SourceDTO($title);
        $sourceData->description = $description;

        return $sourceData;
    }
}
