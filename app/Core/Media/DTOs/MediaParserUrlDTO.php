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

use App\Core\Media\Enums\MediaConversionEnum;

class MediaParserUrlDTO
{
    public function __construct(
        private readonly ?array $media,
        private readonly string $defaultMedia,
        private readonly MediaConversionEnum $conversion
    ) {
    }

    public function getMedia(): ?array
    {
        return $this->media;
    }

    public function getDefaultMedia(): string
    {
        return $this->defaultMedia;
    }

    public function getConversion(): MediaConversionEnum
    {
        return $this->conversion;
    }
}
