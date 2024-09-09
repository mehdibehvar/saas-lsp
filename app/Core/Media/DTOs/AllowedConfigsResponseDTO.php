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

use Illuminate\Support\Collection;

class AllowedConfigsResponseDTO
{
    public function __construct(
        private readonly Collection $mimeTypes,
        private readonly Collection $fileSizes
    )
    {
    }

    public function getMimeTypes(): Collection
    {
        return $this->mimeTypes;
    }

    public function getFileSizes(): Collection
    {
        return $this->fileSizes;
    }

    public function toArray(): array
    {
        return [
            'mime_types' => $this->mimeTypes->toArray(),
            'file_sizes' => $this->fileSizes->toArray()
        ];
    }
}
