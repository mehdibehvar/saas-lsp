<?php

namespace App\Core\Media\Tests\Traits;

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Utilities\MediaPropertyUtility;

trait MediaAssertionsTrait
{
    public function prepareMediaData(MediaEntityContract $media): array
    {
        $dimension = $this->getDimension($media);
        list('type' => $type, 'format' => $format) = MediaPropertyUtility::getTypeAndFormat($media->mime_type);
        $sizeDetails = MediaPropertyUtility::getSizeDetails($media->size);
        return [
            "id" => $media->uuid,
            "collection_name" => $media->collection_name,
            "dimension" => $dimension,
            "format" => $format,
            "url" => $media->full_path_url,
            "mime_type" => $media->mime_type,
            "size" => $media->humanReadableSize,
            "size_details" => $sizeDetails,
            "title" => $media->title,
            "type" => $type,
            "key_name" => $media->key_name,
            "stream_id" => $media->stream_id,
            "stream_service" => $media->stream_service,
            "status" => $media->status,
            "name" => $media->name_with_extension,
            "user" => $this->getMediaUser($media),
            "meta_data" => $this->getMediaMetaData($media),
            "medium_thumbnail" => $this->getMediaMediumThumbnail($media),
            "small_thumbnail" => $this->getMediaSmallThumbnail($media),
        ];
    }

    private function getMediaUser($media): array
    {
        if (!$media->relationLoaded('user')) {
            return [];
        }

        return [
            'id'           => $media->user->id,
            'display_name' => $media->user->display_name,
        ];
    }

    private static function getMediaMetaData($media): array
    {
        return [
            'original_width'  => (int) $media->custom_properties['width'] ?? 0,
            'original_height' => (int) $media->custom_properties['height'] ?? 0,
            'duration'        => (int) $media->custom_properties['duration'] ?? 0,
        ];
    }

    private function getMediaMediumThumbnail($media): array
    {
        if (! $media->hasGeneratedConversion('medium_thumbnail')) {
            return $this->getMediaDefaultConversionThumbnail($media);
        }

        return [
            'url'      => $media->getFullUrl(MediaConversionEnum::MEDIUM_THUMBNAIL->value),
            'width'    => $media->custom_properties['thumbnail_medium_width'],
            'height'   => $media->custom_properties['thumbnail_medium_height'],
        ];
    }

    private function getMediaSmallThumbnail($media): array
    {
        if (! $media->hasGeneratedConversion('small_thumbnail')) {
            return $this->getMediaDefaultConversionThumbnail($media);
        }

        return [
            'url'      => $media->getFullUrl(MediaConversionEnum::SMALL_THUMBNAIL->value),
            'width'    => $media->custom_properties['thumbnail_small_width'],
            'height'   => $media->custom_properties['thumbnail_small_height'],
        ];
    }

    private function getMediaDefaultConversionThumbnail($media): array
    {
        return [
            'url'      => $media->full_path_url,
            'width'    => (int) $media->custom_properties['width'] ?? 0,
            'height'   => (int) $media->custom_properties['height'] ?? 0,
        ];
    }

    public function getDimension(MediaEntityContract $media): array
    {
        return (new MediaPropertyUtility())->calculate(
            $media->custom_properties['width'] ?? 0,
            $media->custom_properties['height'] ?? 0,
        );
    }
}
