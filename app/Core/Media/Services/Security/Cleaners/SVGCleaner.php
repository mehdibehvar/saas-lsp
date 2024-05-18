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

namespace App\Core\Media\Services\Security\Cleaners;

use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Enums\MediaTypeEnum;
use App\Core\Media\Services\Contracts\Security\Cleaners\SVGCleanerService;
use App\Core\Media\Utilities\MimeTypeManager;
use enshrined\svgSanitize\Sanitizer;
use Illuminate\Http\UploadedFile;

class SVGCleaner implements SVGCleanerService
{
    /**
     * Clean svg files.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): bool
    {
        if (MediaTypeEnum::IMAGE === MimeTypeManager::getMediaType($fileSecurityDTO->getFile())) {
            if (\in_array($fileSecurityDTO->getFile()->getMimeType(), ['image/svg', 'image/svg+xml'], true)) {
                $this->cleanSVG($fileSecurityDTO->getFile());
            }
        }

        return true;
    }

    private function cleanSVG(\SplFileInfo|UploadedFile $file): void
    {
        $sanitizer  = new Sanitizer();
        $svg        = file_get_contents($file->getRealPath());
        $cleanedSVG = $sanitizer->sanitize($svg);
        file_put_contents($file->getRealPath(), $cleanedSVG);
    }
}
