<?php

namespace App\Core\Media\Utilities;

use App\Core\Media\DTOs\MediaWithDefaultGeneratorDTO;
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
        if ($transformType === MediaTransformTypeEnum::IMAGE) {
            return self::transformImageWithDefault($entity, $collection);
        }

        if (!$entity?->media) {
            return [];
        }

        $mediaCollection = is_array($entity->media) ? collect($entity->media) : $entity->media;
        $media = $mediaCollection->firstWhere('collection_name', $collection->value);
        if (!$media) {
            return [];
        }

        $transformer = self::getTransformer($transformType);
        return $transformer->transform($media);
    }

    public static function handleMany(
        $entity,
        MediaCollectionEnum $collection,
        MediaTransformTypeEnum $transformType = MediaTransformTypeEnum::DEFAULT
    )
    {
        if (!$entity?->media) {
            return [];
        }

        $mediaCollection = is_array($entity->media) ? collect($entity->media) : $entity->media;
        $media = $mediaCollection->where('collection_name', $collection->value);

        if (!$media) {
            return [];
        }

        $transformer = self::getTransformer($transformType);
        return $transformer->transformMany($media);
    }

    private static function getTransformer(MediaTransformTypeEnum $transformType)
    {
        return match($transformType) {
            MediaTransformTypeEnum::IMAGE => resolve(ImageTransformer::class),
            MediaTransformTypeEnum::VIDEO => resolve(VideoTransformer::class),
            default => resolve(MediaTransformer::class),
        };
    }

    private static function transformImageWithDefault($entity, MediaCollectionEnum $collection): array
    {
        $mediaObject = MediaObjectGenerator::handleMediaWithDefault(new MediaWithDefaultGeneratorDTO(
            model: $entity,
            collectionName: $collection->value,
        ))->toArray();

        unset($mediaObject['user']);
        unset($mediaObject['key_name']);
        unset($mediaObject['stream_id']);
        unset($mediaObject['stream_service']);

        return $mediaObject;
    }
}
