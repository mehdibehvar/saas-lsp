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

use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Core\Media\ValueObjects\AbstractMediaValueObject;
use App\Core\Media\ValueObjects\Contracts\MediaConversionValueObjectContract;
use App\Core\Media\ValueObjects\Contracts\MediaMetaDataValueObjectContract;

class MediaLibraryValueObject extends AbstractMediaValueObject
{
    public function getId(): string
    {
        return $this->getMedia()->uuid;
    }

    //    public function getFilename(): string
    //    {
    //        return $this->getMedia()->file_name;
    //    }

    public function getTitle(): ?string
    {
        return $this->getMedia()->title;
    }

    public function getStreamId(): ?string
    {
        return $this->getMedia()->stream_id;
    }

    public function getStreamService(): ?string
    {
        return $this->getMedia()->stream_service;
    }

    public function getKeyName(): ?string
    {
        return $this->getMedia()->key_name;
    }

    public function getUser(): array
    {
        if (!$this->getMedia()->relationLoaded('user')) {
            return [];
        }

        return [
            'id'           => $this->getMedia()->user->id,
            'display_name' => $this->getMedia()->user->display_name,
        ];
    }

    public function getStatus(): MediaStatusEnum
    {
        return MediaStatusEnum::from($this->getMedia()->status);
    }

    public function getOriginalName(): ?string
    {
        return $this->getMedia()->original_name;
    }

    public function getCollectionName(): string
    {
        return $this->getMedia()->collection_name;
    }

    public function getUrl(): string
    {
        return $this->getMedia()->full_path_url;
    }

    public function getMimeType(): string
    {
        return $this->getMedia()->mime_type;
    }

    public function getExtension(): string
    {
        return $this->getMedia()->extension;
    }

    public function getSize(): int|string
    {
        return $this->getMedia()->size;
    }

    public function getHumanReadableSize(): string
    {
        return $this->getMedia()->humanReadableSize;
    }

    public function getMediumThumbnail(): array|MediaConversionValueObjectContract
    {
        return $this->getMedia()->hasGeneratedConversion(MediaConversionEnum::MEDIUM_THUMBNAIL->value)
            ? new MediaLibraryConversionValueObject(
            $this->getMedia()->getFullUrl(MediaConversionEnum::MEDIUM_THUMBNAIL->value),
            $this->getMedia()->custom_properties['thumbnail_medium_width'],
            $this->getMedia()->custom_properties['thumbnail_medium_height']
        ) : [];
    }

    public function getSmallThumbnail(): array|MediaConversionValueObjectContract
    {
        return $this->getMedia()->hasGeneratedConversion(MediaConversionEnum::SMALL_THUMBNAIL->value)
            ? new MediaLibraryConversionValueObject(
            $this->getMedia()->getFullUrl(MediaConversionEnum::SMALL_THUMBNAIL->value),
            $this->getMedia()->custom_properties['thumbnail_small_width'],
            $this->getMedia()->custom_properties['thumbnail_small_height']
        ) : [];
    }

    public function getMetaData(): MediaMetaDataValueObjectContract
    {
        return new MediaLibraryMetaDataValueObject($this->getMedia()->custom_properties);
    }
}
