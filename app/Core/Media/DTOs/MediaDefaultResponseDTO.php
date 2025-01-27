<?php

namespace App\Core\Media\DTOs;

class MediaDefaultResponseDTO
{
    public function __construct(
        private readonly string $url,
        private readonly string $mimeType,
        private readonly string $extension,
        private readonly string $size,
        private readonly string $humanReadableSize,
        private readonly string $name,
        private readonly array  $metaData = [],
        private readonly array  $mediumThumbnail = [],
        private readonly array  $smallThumbnail = [],
        private readonly array  $dimension = [],
    )
    {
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
}
