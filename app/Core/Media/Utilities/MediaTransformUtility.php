<?php

namespace App\Core\Media\Utilities;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Http\Transformers\V3\Client\ImageTransformer;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Media\Http\Transformers\V3\Client\VideoTransformer;

class MediaTransformUtility
{
    public static function handle(
        $entity,
        MediaCollectionEnum $collection,
        MediaTransformTypeEnum $transformType = MediaTransformTypeEnum::DEFAULT
    )
    {
        $mediaCollection = is_array($entity->media) ? collect($entity->media) : $entity->media;
        $media = $mediaCollection->firstWhere('collection_name', $collection->value);
        if (!$media) {
            return [];
        }

        $transformer = match($transformType) {
            MediaTransformTypeEnum::IMAGE => resolve(ImageTransformer::class),
            MediaTransformTypeEnum::VIDEO => resolve(VideoTransformer::class),
            default => resolve(MediaTransformer::class),
        };
        return $transformer->transform($media);
    }

    public static function handleMultiple(
        $entity,
        MediaCollectionEnum $collection,
        MediaTransformTypeEnum $transformType = MediaTransformTypeEnum::DEFAULT
    )
    {
        $mediaCollection = is_array($entity->media) ? collect($entity->media) : $entity->media;
        $media = $mediaCollection->where('collection_name', $collection->value);
        if (!$media) {
            return [];
        }

        $transformer = match($transformType) {
            MediaTransformTypeEnum::IMAGE => resolve(ImageTransformer::class),
            MediaTransformTypeEnum::VIDEO => resolve(VideoTransformer::class),
            default => resolve(MediaTransformer::class),
        };
        return $transformer->transformMany($media);
    }
}
