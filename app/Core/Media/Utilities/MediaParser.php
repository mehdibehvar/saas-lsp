<?php

namespace App\Core\Media\Utilities;

use App\Core\Media\DTOs\MediaParserUrlDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;

class MediaParser
{
    public static function getMediaUrl(MediaParserUrlDTO $DTO): string
    {
        $media = $DTO->getMedia();
        if (!self::isValidMedia($media)) {
            return $DTO->getDefaultMedia();
        }

        if ($DTO->getConversion() === MediaConversionEnum::ORIGINAL) {
            return $media['url'];
        }

        if (in_array($media['collection_name'], MediaCollectionEnum::getImageConversionableCollections())) {
            return $media[$DTO->getConversion()->value]['url'] ?? $media['url'];
        }

        return $media['url'];
    }

    public static function getMediaTitle(array $media): string
    {
        return $media['title'] ?? '';
    }

    private static function isValidMedia(array $media): bool
    {
        return !empty($media) && isset($media['collection_name']) && isset($media['url']);
    }
}
