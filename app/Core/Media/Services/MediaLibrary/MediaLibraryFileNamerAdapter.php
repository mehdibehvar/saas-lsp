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

namespace App\Core\Media\Services\MediaLibrary;

use App\Core\Media\Utilities\MediaFile;
use Spatie\MediaLibrary\Conversions\Conversion;
use Spatie\MediaLibrary\Support\FileNamer\DefaultFileNamer;

class MediaLibraryFileNamerAdapter extends DefaultFileNamer
{
    public function originalFileName(string $fileName): string
    {
        return MediaFile::sanitizeFileName($fileName);
    }

    public function conversionFileName(string $fileName, Conversion $conversion): string
    {
        $pathInfo = pathinfo($fileName);
        $originalFileName = $pathInfo['filename'];

        return $originalFileName . "-{$conversion->getName()}";
    }

    public function responsiveFileName(string $fileName): string
    {
        return $this->originalFileName($fileName);
    }
}
