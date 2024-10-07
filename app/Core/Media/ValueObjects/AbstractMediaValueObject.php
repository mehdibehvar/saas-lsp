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

namespace App\Core\Media\ValueObjects;

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\ValueObjects\Contracts\MediaConversionValueObjectContract;
use App\Core\Media\ValueObjects\Contracts\MediaValueObjectContract;
use App\Core\Media\ValueObjects\MediaLibrary\MediaLibraryConversionValueObject;
use Illuminate\Support\Collection;

abstract class AbstractMediaValueObject implements MediaValueObjectContract
{
    public function __construct(
        private readonly MediaEntityContract $media
    ) {
    }

    public function getMedia(): MediaEntityContract
    {
        return $this->media;
    }

    public function toArray(): array
    {
        $array = [
            'id' => $this->getId(),
            'collection_name' => $this->getCollectionName(),
            'url'             => $this->getUrl(),
            'mime_type'       => $this->getMimeType(),
            'size'            => $this->getHumanReadableSize(),
            'title'           => $this->getTitle(),
            'key_name'        => $this->getKeyName(),
            'user'            => $this->getUser(),
            'stream_id'       => $this->getStreamId(),
            'stream_service'  => $this->getStreamService(),
            'status'          => $this->getStatus()->value,
            'original_name'   => $this->getOriginalName(),
            'meta_data'       => $this->getMetaData()->toArray(),
        ];

        if (!in_array($this->getCollectionName(), MediaCollectionEnum::getImageConversionableCollections())) {
            return $array;
        }

        $array['medium_thumbnail'] = $this->getMedia()->hasGeneratedConversion(MediaConversionEnum::MEDIUM_THUMBNAIL->value)
            ? $this->getMediumThumbnail()->toArray()
            : $this->getDefaultConversionThumbnail()->toArray();

        $array['small_thumbnail'] = $this->getMedia()->hasGeneratedConversion(MediaConversionEnum::SMALL_THUMBNAIL->value)
            ? $this->getSmallThumbnail()->toArray()
            : $this->getDefaultConversionThumbnail()->toArray();

        return $array;
    }

    public function toCollection(): Collection
    {
        $collection = collect($this->toArray())
            ->put('metaData', $this->getMetaData()->toCollection())
        ;

        if (!\is_array($this->getMediumThumbnail())
            && $this->getMediumThumbnail() instanceof MediaConversionValueObjectContract
        ) {
            $collection = $collection->put('mediumThumbnail', $this->getMediumThumbnail()->toCollection());
        }

        if (!\is_array($this->getSmallThumbnail())
            && $this->getMediumThumbnail() instanceof MediaConversionValueObjectContract
        ) {
            $collection = $collection->put('smallThumbnail', $this->getSmallThumbnail()->toCollection());
        }

        return $collection;
    }

    private function getDefaultConversionThumbnail(): MediaConversionValueObjectContract
    {
        return new MediaLibraryConversionValueObject(
            url: $this->getUrl(),
            width: $this->getMetaData()->getOriginalWidth(),
            height: $this->getMetaData()->getOriginalHeight()
        );
    }
}
