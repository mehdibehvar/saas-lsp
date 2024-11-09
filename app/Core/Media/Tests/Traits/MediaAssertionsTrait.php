<?php

namespace App\Core\Media\Tests\Traits;

use App\Core\Media\Entities\Contracts\MediaEntityContract;

trait MediaAssertionsTrait
{
    public function prepareMediaData(MediaEntityContract $media): array
    {
        return [
            "id" => $media->id,
            "collection_name" => $media->collection_name,
            "url" => $media->url,
            "mime_type" => $media->mime_type,
            "size" => $media->size,
            "title" => $media->title,
            "key_name" => $media->key_name,
            "user" => $media->user,
            "stream_id" => $media->stream_id,
            "stream_service" => $media->stream_service,
            "status" => $media->status,
            "name" => $media->name,
            "meta_data" => [
                "original_width" => $media->meta_data['original_width'],
                "original_height" => $media->meta_data['original_height'],
                "duration" => $media->meta_data['duration'],
            ],
            "medium_thumbnail" => [
                "url" => $media->medium_thumbnail['url'],
                "width" => $media->medium_thumbnail['width'],
                "height" => $media->medium_thumbnail['height'],
            ],
            "small_thumbnail" => [
                "url" => $media->small_thumbnail['url'],
                "width" => $media->small_thumbnail['width'],
                "height" => $media->small_thumbnail['height'],
            ],
        ];
    }
}
