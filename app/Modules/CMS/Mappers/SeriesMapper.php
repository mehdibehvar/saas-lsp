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

namespace App\Modules\CMS\Mappers;

use App\Core\User\Entities\User;
use App\Modules\CMS\DTOs\SeriesDTO;
use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Illuminate\Http\Request;

/**
 * Mapper class for Series entity and DTO conversions.
 *
 * This class provides static methods to map between Series entities, DTOs,
 * and HTTP requests. It ensures proper data transformation and type safety
 * during these conversions.
 */
class SeriesMapper
{
    /**
     * Maps a SeriesDTO to a Series entity.
     *
     * Updates or creates a Series entity with data from the provided DTO.
     * This method handles the conversion of DTO properties to their corresponding
     * entity fields, maintaining proper data types and relationships.
     *
     * @param Series    $series    The target Series entity to map data into
     * @param SeriesDTO $seriesDTO The source DTO containing the data
     *
     * @return Series The updated Series entity
     */
    public static function entityMap(Series $series, SeriesDTO $seriesDTO): Series
    {
        $series->slug        = $seriesDTO->slug;
        $series->title_fa    = $seriesDTO->titleFa;
        $series->title_en    = $seriesDTO->titleEn;
        $series->type        = $seriesDTO->type;
        $series->description = $seriesDTO->description;
        $series->status      = $seriesDTO->status;
        $series->cache       = $seriesDTO->cache;
        $series->created_by  = $seriesDTO->createdBy;

        return $series;
    }

    /**
     * Creates a SeriesDTO from an HTTP request.
     *
     * Extracts data from the request and user to create a new SeriesDTO instance.
     * Handles proper type conversion for enums and provides default values where needed.
     *
     * @param Request $request The HTTP request containing series data
     * @param User    $user    The authenticated user creating/updating the series
     *
     * @return SeriesDTO A new DTO instance populated with request data
     */
    public static function requestMap(Request $request, User $user): SeriesDTO
    {
        $seriesDTO = new SeriesDTO(
            slug: $request->get('slug'),
            creator: $user,
            status: SeriesStatus::tryFrom($request->get('status', SeriesStatus::Draft->value)),
            type: SeriesType::tryFrom($request->get('type', SeriesType::General->value))
        );

        $seriesDTO->titleFa     = $request->get('title_fa');
        $seriesDTO->titleEn     = $request->get('title_en');
        $seriesDTO->description = $request->get('description');
        $seriesDTO->cache       = $request->get('cache');
        $seriesDTO->uniqueId    = $request->get('unique_id');

        return $seriesDTO;
    }
}
