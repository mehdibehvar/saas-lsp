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

class MediaValueObjectResponseDTO
{
    public function __construct(
        private readonly string $collectionName,
        private readonly string $url,
        private readonly string $mimeType,
        private readonly string $format,
        private readonly string $type,
        private readonly string $extension,
        private readonly string $size,
        private readonly array $sizeDeatails,
        private readonly string $humanReadableSize,
        private readonly string $status,
        private readonly ?string $name,
        private readonly ?string $id = null,
        private readonly ?string $title = null,
        private readonly ?string $keyName = null,
        private readonly ?string $streamId = null,
        private readonly ?string $streamService = null,
        private readonly array $user = [],
        private readonly array $metaData = [],
        private readonly array $mediumThumbnail = [],
        private readonly array $smallThumbnail = [],
        private readonly array $dimension = [],
    ) {
    }

    public function getCollectionName(): string
    {
        return $this->collectionName;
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getKeyName(): ?string
    {
        return $this->keyName;
    }

    public function getStreamId(): ?string
    {
        return $this->streamId;
    }

    public function getStreamService(): ?string
    {
        return $this->streamService;
    }

    public function getUser(): array
    {
        return $this->user;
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

    public function getDimension(): array
    {
        return $this->dimension;
    }

    public function getHumanReadableSize(): string
    {
        return $this->humanReadableSize;
    }

    public function getExtension(): string
    {
        return $this->extension;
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
        return $this->sizeDeatails;
    }

    public function toArray(): array
    {
        $array = [
            'id'              => $this->getId(),
            'collection_name' => $this->getCollectionName(),
            'url'             => $this->getUrl(),
            'mime_type'       => $this->getMimeType(),
            'type'            => $this->getType(),
            'format'          => $this->getFormat(),
            'size'            => $this->getHumanReadableSize(),
            'size_details'     => $this->getSizeDetails(),
            'title'           => $this->getTitle(),
            'key_name'        => $this->getKeyName(),
            'user'            => $this->getUser(),
            'stream_id'       => $this->getStreamId(),
            'stream_service'  => $this->getStreamService(),
            'status'          => $this->getStatus(),
            'name'            => $this->getName(),
            'meta_data'       => $this->getMetaData(),
            'dimension'       => $this->getDimension(),
        ];

        if (!empty($this->getMediumThumbnail())) {
            $array['medium_thumbnail'] = $this->getMediumThumbnail();
        }

        if (!empty($this->getSmallThumbnail())) {
            $array['small_thumbnail'] = $this->getSmallThumbnail();
        }

        return $array;
    }

    public function toObject(): object
    {
        return (object) $this->toArray();
    }
}
