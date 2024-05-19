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
use App\Core\Platform\Entities\Setting;
use App\Core\User\Facades\UserService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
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
        $mimeTypes = self::loadCollectionMimeTypes();

        $collection = collect($mimeTypes->firstWhere('collection', $collection->value));

        if (!isset($collection['options'])) {
            throw new \Exception('Collection mime types not found. Please check the settings');
        }

        return collect($collection['options']);
    }

    public static function loadCollectionMimeTypes(): Collection
    {
        return collect(Cache::rememberForever('media.collection.mime_types', static function () {
            $settings = Setting::query()->where('key', 'media_collection_mime_types')->get();

            return $settings->map(static function ($setting) {
                return [
                    'collection' => $setting->value,
                    'options'    => $setting->options,
                ];
            })->toArray();
        }));
    }

    public static function getMediaPositionMimeTypes(?int $positionId = null): Collection
    {
        $defaultMimeTypes = [
            'image/jpeg',
            'image/jpg',
            'image/png',
        ];
        $position = $positionId ?? UserService::user()->position;
        if (!$position) {
            return collect($defaultMimeTypes);
        }

        $settings = collect(Cache::rememberForever('media.position.mime_types', static function () {
            return Setting::query()
                ->where('key', 'media_position_mime_types')
                ->get()
                ->map(static function ($setting) {
                    return [
                        'position' => $setting->value,
                        'options'  => $setting->options,
                    ];
                })
                ->toArray()
            ;
        }));

        $positionMimeTypes = $settings->firstWhere('position', $position->id);

        return collect($positionMimeTypes['options'] ?? $defaultMimeTypes);
    }
}
