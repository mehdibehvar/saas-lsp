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

namespace App\Core\Media\Utilities;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTypeEnum;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class MimeTypeManager
{
    public static function getMediaType(\SplFileInfo|string|UploadedFile $media): MediaTypeEnum
    {
        $mimeType          = \is_string($media) ? self::getMimeType($media) : $media->getMimeType();
        $documentMimetypes = config('media.mime_types.documents');

        return match (true) {
            str_starts_with($mimeType, 'image/')           => MediaTypeEnum::IMAGE,
            str_starts_with($mimeType, 'video/')           => MediaTypeEnum::VIDEO,
            str_starts_with($mimeType, 'audio/')           => MediaTypeEnum::AUDIO,
            \in_array($mimeType, $documentMimetypes, true) => MediaTypeEnum::DOCUMENT,
            default                                        => MediaTypeEnum::ELSE,
        };
    }

    public static function getMimeType(string $mediaUrl): string
    {
        $fileHeaders = get_headers($mediaUrl, true);

        return $fileHeaders['Content-Type'];
    }

    public static function getDefaultMediaCollection(?string $mimeType): string
    {
        $documentMimetypes = config('media.mime_types.documents');

        return match (true) {
            str_starts_with($mimeType, 'image/')           => MediaCollectionEnum::IMAGES->value,
            str_starts_with($mimeType, 'video/')           => MediaCollectionEnum::VIDEOS->value,
            str_starts_with($mimeType, 'audio/')           => MediaCollectionEnum::AUDIOS->value,
            \in_array($mimeType, $documentMimetypes, true) => MediaCollectionEnum::DOCUMENTS->value,
            default                                        => MediaCollectionEnum::DEFAULT->value,
        };
    }

    public static function getMediaCollectionMimeTypes(MediaCollectionEnum $collection): Collection
    {
        $mimeTypes = setting('media_collection_mime_types_' . $collection->value);
        if (!$mimeTypes) {
            return collect([
                'image/jpeg',
                'image/jpg',
                'image/png',
            ]);
        }
        return collect(json_decode($mimeTypes));
    }

    public static function getMediaCollectionFileSize(MediaCollectionEnum $collection): ?int
    {
        $fileSize = setting('media_collection_file_size_' . $collection->value);
        return !is_null($fileSize) ? (int) $fileSize : null;
    }

    public static function getAllMediaCollectionMimeTypes(): Collection
    {
        $collections = MediaCollectionEnum::getValues();
        return Cache::rememberForever('media_collection_mime_types', function () use ($collections) {
            return collect($collections)->mapWithKeys(function ($collection) {
                return [$collection => self::getMediaCollectionMimeTypes(MediaCollectionEnum::from($collection))->toArray()];
            });
        });
    }

    public static function getAllMediaCollectionFileSizes(): Collection
    {
        $collections = MediaCollectionEnum::getValues();
        return Cache::rememberForever('media_collection_file_sizes', function () use ($collections) {
            return collect($collections)->mapWithKeys(function ($collection) {
                return [$collection => self::getMediaCollectionFileSize(MediaCollectionEnum::from($collection))];
            });
        });
    }

    public static function getMediaPositionMimeTypes(?int $positionId = null): Collection
    {
        $defaultMimeTypes = [
            'image/jpeg',
            'image/jpg',
            'image/png',
        ];

        if (! $positionId && ! Auth::check()) {
            return collect($defaultMimeTypes);
        }

        $position = $positionId ? Position::find($positionId) : Auth::user()->position;
        if (!$position) {
            return collect($defaultMimeTypes);
        }

        return collect(json_decode(setting('media_position_mime_types_' . $position->id, '')) ?? $defaultMimeTypes);
    }
}
