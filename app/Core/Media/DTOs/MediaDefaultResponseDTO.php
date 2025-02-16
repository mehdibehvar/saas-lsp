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

class MediaDefaultResponseDTO
{
    public function __construct(
        private readonly string $url,
        private readonly string $mimeType,
        private readonly string $format,
        private readonly string $type,
        private readonly string $extension,
        private readonly string $size,
        private readonly string $humanReadableSize,
        private readonly string $name,
        private readonly array $sizeDetails = [],
        private readonly array $metaData = [],
        private readonly array $mediumThumbnail = [],
        private readonly array $smallThumbnail = [],
        private readonly array $dimension = [],
    ) {
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function getSize(): string
    {
        return $this->size;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getMetaData(): array
    {
        return $this->metaData;
    }

    public function getMediumThumbnail(): array
    {
        return $this->mediumThumbnail;
    }

    public function getSmallThumbnail(): array
    {
        return $this->smallThumbnail;
    }

    public function getHumanReadableSize(): string
    {
        return $this->humanReadableSize;
    }

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function getDimension(): array
    {
        return $this->dimension;
    }

    public function getFormat(): string
    {
        return $this->format;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getSizeDetails(): array
    {
        return $this->sizeDetails;
    }

    public function toArray(): array
    {
        return [
            'url' => $this->url,
            'mime_type' => $this->mimeType,
            'type' => $this->type,
            'format' => $this->format,
            'extension' => $this->extension,
            'size' => $this->size,
            'human_readable_size' => $this->humanReadableSize,
            'name' => $this->name,
            'meta_data' => $this->metaData,
            'medium_thumbnail' => $this->mediumThumbnail,
            'small_thumbnail' => $this->smallThumbnail,
            'dimension' => $this->dimension,
            'size_details' => $this->sizeDetails,
        ];
    }
}
