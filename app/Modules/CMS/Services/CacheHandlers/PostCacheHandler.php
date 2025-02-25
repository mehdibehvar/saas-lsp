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

namespace App\Modules\CMS\Services\CacheHandlers;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Modules\CMS\Entities\Post;
use App\Services\Cache\CacheHandler;
use Illuminate\Database\Eloquent\Model;

/**
 * Cache handler for Post entities.
 *
 * This class manages the caching of Post-related data, particularly media transformations
 * and thumbnails. It implements the CacheHandler interface to provide standardized
 * caching behavior across the application.
 */
class PostCacheHandler implements CacheHandler
{
    /**
     * Determines the host model ID based on the related model.
     *
     * This method identifies if a given model (particularly MediaLibrary instances)
     * is related to a Post entity and returns the corresponding Post ID.
     *
     * @param Model $relatedModel The model to check for Series relationship
     *
     * @return null|int Returns the Series ID if related, null otherwise
     */
    public function getHostModelID(Model $relatedModel): ?int
    {
        $class      = \get_class($relatedModel);
        $morphClass = (new Post())->getMorphClass();

        return match (true) {
            MediaLibrary::class === $class && $relatedModel->model_type === $morphClass => (int) $relatedModel->model_id,
            default                                                                     => null
        };
    }

    /**
     * Generates and caches media data for a Post entity.
     *
     * Retrieves the Post entity and processes its media using MediaTransformUtility
     * to generate media data. This method is typically called when media
     * cache needs to be created or refreshed.
     *
     * @param int    $postId    The ID of the Post entity
     * @param string $eventName The name of the event that triggered the cache update
     *
     * @return int Returns the number of transformed media data
     */
    public function uploadedMediaCount(int $postId, string $eventName): int
    {
        $morphClass = (new Post())->getMorphClass();

        return MediaLibrary::query()
            ->where('model_type', $morphClass)
            ->where('collection_name', MediaCollectionEnum::MEDIA->value)
            ->where('model_id', $postId)
            ->count()
        ;
    }

    /**
     * Generates and caches gallery data for a Post entity.
     *
     * Retrieves the Post entity and processes its gallery images using MediaTransformUtility
     * to generate gallery data. This method is typically called when gallery
     * cache needs to be created or refreshed.
     *
     * @param int    $postId    The ID of the Post entity
     * @param string $eventName The name of the event that triggered the cache update
     *
     * @return int Returns the number of transformed gallery data
     */
    public function uploadedGalleryCount(int $postId, string $eventName): int
    {
        $morphClass = (new Post())->getMorphClass();

        return MediaLibrary::withoutEvents(
            static fn () => MediaLibrary::query()
                ->where('model_type', $morphClass)
                ->where('collection_name', MediaCollectionEnum::GALLERY->value)
                ->where('model_id', $postId)
                ->count()
        );
    }
}
