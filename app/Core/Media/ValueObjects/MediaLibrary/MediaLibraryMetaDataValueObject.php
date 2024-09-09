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

namespace App\Core\Media\ValueObjects\MediaLibrary;

use App\Core\Media\ValueObjects\AbstractMediaMetaDataValueObject;

class MediaLibraryMetaDataValueObject extends AbstractMediaMetaDataValueObject
{
    public function getOriginalWidth(): int
    {
        return (int) $this->metaData['width'] ?? 0;
    }

    public function getOriginalHeight(): int
    {
        return (int) $this->metaData['height'] ?? 0;
    }

    public function getDuration(): int|float
    {
        return (int) $this->metaData['duration'] ?? 0;
    }
}
