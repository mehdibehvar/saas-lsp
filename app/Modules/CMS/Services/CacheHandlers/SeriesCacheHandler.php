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
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Modules\CMS\Entities\Series;
use App\Services\Cache\CacheHandler;
use Illuminate\Database\Eloquent\Model;

/**
 * Cache handler for Series entities.
 *
 * This class manages the caching of Series-related data, particularly media transformations
 * and thumbnails. It implements the CacheHandler interface to provide standardized
 * caching behavior across the application.
 */
class SeriesCacheHandler implements CacheHandler
{
    /**
     * Determines the host model ID based on the related model.
     *
     * This method identifies if a given model (particularly MediaLibrary instances)
     * is related to a Series entity and returns the corresponding Series ID.
     *
     * @param Model $relatedModel The model to check for Series relationship
     *
     * @return null|int Returns the Series ID if related, null otherwise
     */
    public function getHostModelID(Model $relatedModel): ?int
    {
        $class      = \get_class($relatedModel);
        $morphClass = (new Series())->getMorphClass();

        return match (true) {
            MediaLibrary::class === $class && $relatedModel->model_type === $morphClass => (int) $relatedModel->model_id,
            default                                                                     => null
        };
    }

    /**
     * Generates and caches thumbnail data for a Series entity.
     *
     * Retrieves the Series entity and processes its image using MediaTransformUtility
     * to generate thumbnail data. This method is typically called when thumbnail
     * cache needs to be created or refreshed.
     *
     * @param int    $seriesId  The ID of the Series entity
     * @param string $eventName The name of the event that triggered the cache update
     *
     * @return array<string, mixed> Returns an array containing the transformed media data
     */
    public function thumbnail(int $seriesId, string $eventName): array
    {
        $series = Series::withoutEvents(static fn () => Series::query()->find($seriesId));

        return MediaTransformUtility::handle(
            $series,
            MediaCollectionEnum::IMAGE,
            MediaTransformTypeEnum::IMAGE
        );
    }
}
