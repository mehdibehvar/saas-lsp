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

namespace App\Core\Media\DTOs;

use Illuminate\Http\UploadedFile;

class FileSecurityDTO
{
    public function __construct(
        private readonly \SplFileInfo|UploadedFile $file,
        private readonly null|\SplFileInfo|UploadedFile $tmpFile = null,
    ) {
    }

    public function getFilePath(): string
    {
        return $this->file->getPathname();
    }

    public function getFile(): \SplFileInfo|UploadedFile
    {
        return $this->file;
    }

    public function getTmpFilePath(): ?string
    {
        return $this->tmpFile?->getPathname();
    }

    public function getTmpFile(): null|\SplFileInfo|UploadedFile
    {
        return $this->tmpFile;
    }
}
