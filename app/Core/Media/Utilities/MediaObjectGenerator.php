<?php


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

namespace App\Core\Media\Utilities;

use App\Core\Media\DTOs\MediaValueObjectCollectionResponseDTO;
use App\Core\Media\DTOs\MediaValueObjectResponseDTO;
use App\Core\Media\DTOs\MediaWithDefaultGeneratorDTO;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use Illuminate\Database\Eloquent\Collection;

class MediaObjectGenerator
{
    public static function handleMedia(MediaEntityContract $media): MediaValueObjectResponseDTO
    {
        list('type' => $type , 'format' => $format) = self::getTypeAndFormat($media->mime_type);
        return new MediaValueObjectResponseDTO(
            collectionName: $media->collection_name,
            url: $media->full_path_url,
            mimeType: $media->mime_type,
            format: $format,
            type: $type,
            extension: $media->extension,
            size: $media->size,
            sizeDeatails: self::getSizeDetails($media->size),
            humanReadableSize: $media->humanReadableSize,
            status: $media->status,
            name: $media->name_with_extension ?? $media->file_name,
            id: $media->uuid,
            title: $media->title,
            keyName: $media->key_name,
            streamId: $media->stream_id,
            streamService: $media->stream_service,
            user: self::getUser($media),
            metaData: self::getMetaData($media),
            mediumThumbnail: self::getMediumThumbnail($media),
            smallThumbnail: self::getSmallThumbnail($media),
            dimension: self::getDimension($media),
        );
    }

    public static function handleMediaCollection(Collection $mediaCollection): MediaValueObjectCollectionResponseDTO
    {
        $mediaValueObjects = [];
        $mediaCollection->each(function ($media) use (&$mediaValueObjects): void {
            $mediaValueObjects[] = self::handleMedia($media);
        });

        return new MediaValueObjectCollectionResponseDTO(...$mediaValueObjects);
    }

    public static function handleMediaWithDefault(MediaWithDefaultGeneratorDTO $DTO): MediaValueObjectResponseDTO
    {
        $mediaCollection = \is_array($DTO->getModel()->media) ? collect($DTO->getModel()->media) : $DTO->getModel()->media;
        $media           = $mediaCollection->firstWhere('collection_name', $DTO->getCollectionName());
        if (!$media) {
            return self::getDefaultMedia($DTO);
        }

        return self::handleMedia($media);
    }

    private static function getDefaultMedia(MediaWithDefaultGeneratorDTO $DTO): MediaValueObjectResponseDTO
    {
        $entityDefaultMedia = $DTO->getModel()->getMediaDefaultReplacements();
        $defaultMediaKey    = $entityDefaultMedia[$DTO->getCollectionName()] ?? MediaDefaultsEnum::IMAGE1280x720->value;
        $defaultMedia       = MediaDefaultReplacement::handleDefaultMedia($defaultMediaKey);
        list('type' => $type, 'format' => $format) = self::getTypeAndFormat($defaultMedia->getMimeType());

        return new MediaValueObjectResponseDTO(
            collectionName: $DTO->getCollectionName(),
            url: $defaultMedia->getUrl(),
            mimeType: $defaultMedia->getMimeType(),
            format: $format,
            type: $type,
            extension: $defaultMedia->getExtension(),
            size: $defaultMedia->getSize(),
            sizeDeatails: self::getSizeDetails($defaultMedia->getSize()),
            humanReadableSize: $defaultMedia->getHumanReadableSize(),
            status: MediaStatusEnum::ACTIVE->value,
            name: $defaultMedia->getName(),
            id: '',
            title: '',
            keyName: '',
            streamId: '',
            streamService: '',
            user: [],
            metaData: $defaultMedia->getMetaData(),
            mediumThumbnail: $defaultMedia->getMediumThumbnail(),
            smallThumbnail: $defaultMedia->getSmallThumbnail(),
            dimension: $defaultMedia->getDimension(),
        );
    }

    private static function getUser($media): array
    {
        if (!$media->relationLoaded('user')) {
            return [];
        }

        return [
            'id'           => $media->user->id,
            'display_name' => $media->user->display_name,
        ];
    }

    private static function getMetaData($media): array
    {
        return [
            'original_width'  => (int) $media->custom_properties['width']   ?? 0,
            'original_height' => (int) $media->custom_properties['height'] ?? 0,
            'duration'        => (int) $media->custom_properties['duration']      ?? 0,
        ];
    }

    private static function getDimension($media): array
    {
        $width  = (int) $media->custom_properties['width']   ?? 0;
        $height = (int) $media->custom_properties['height'] ?? 0;

        return resolve(DimensionUtility::class)->calculate($width, $height);
    }

    private static function getMediumThumbnail($media): array
    {
        if (!$media->hasGeneratedConversion('medium_thumbnail')) {
            return self::getDefaultConversionThumbnail($media);
        }

        return [
            'url'    => $media->getFullUrl(MediaConversionEnum::MEDIUM_THUMBNAIL->value),
            'width'  => $media->custom_properties['thumbnail_medium_width'],
            'height' => $media->custom_properties['thumbnail_medium_height'],
        ];
    }

    private static function getSmallThumbnail($media): array
    {
        if (!$media->hasGeneratedConversion('small_thumbnail')) {
            return self::getDefaultConversionThumbnail($media);
        }

        return [
            'url'    => $media->getFullUrl(MediaConversionEnum::SMALL_THUMBNAIL->value),
            'width'  => $media->custom_properties['thumbnail_small_width'],
            'height' => $media->custom_properties['thumbnail_small_height'],
        ];
    }

    private static function getDefaultConversionThumbnail($media): array
    {
        return [
            'url'    => $media->full_path_url,
            'width'  => (int) $media->custom_properties['width']   ?? 0,
            'height' => (int) $media->custom_properties['height'] ?? 0,
        ];
    }

    private static function getTypeAndFormat($mime_type): array
    {
        if (empty($mime_type) || !str_contains($mime_type, '/')) {
            return ['type' => '', 'format' =>''];
        }

        $parts = explode('/', $mime_type);
        return ['type' => $parts[0], 'format' => $parts[1]];
    }

    private static function getSizeDetails($size): array
    {
        return [
            'bytes' => $size,
            'human' => [
                'default' => file_size_human_readable($size),
            ]
        ];
    }
}
