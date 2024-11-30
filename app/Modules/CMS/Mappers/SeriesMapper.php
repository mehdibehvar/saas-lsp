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

class SeriesMapper
{
    public static function entityMap(Series $series, SeriesDTO $seriesDTO): Series
    {
        $series->slug        = $seriesDTO->slug;
        $series->title_fa    = $seriesDTO->titleFa;
        $series->title_en    = $seriesDTO->titleEn;
        $series->type        = $seriesDTO->type;
        $series->description = $seriesDTO->description;
        $series->thumbnail   = $seriesDTO->thumbnail;
        $series->status      = $seriesDTO->status;
        $series->cache       = $seriesDTO->cache;
        $series->created_by  = $seriesDTO->createdBy;

        return $series;
    }

    public static function requestMap(Request $request, User $user): SeriesDTO
    {
        $seriesDTO = new SeriesDTO(
            $request->get('slug'),
            $user
        );

        $seriesDTO->titleFa     = $request->get('title_fa');
        $seriesDTO->titleEn     = $request->get('title_en');
        $seriesDTO->type        = SeriesType::tryFrom($request->get('type', SeriesType::General->value));
        $seriesDTO->description = $request->get('description');
        $seriesDTO->thumbnail   = $request->get('thumbnail');
        $seriesDTO->status      = SeriesStatus::tryFrom($request->get('status', SeriesStatus::Draft->value));
        $seriesDTO->cache       = $request->get('cache');
        $seriesDTO->createdBy   = $user->id;

        return $seriesDTO;
    }
}
