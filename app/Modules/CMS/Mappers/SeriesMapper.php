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

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Modules\CMS\DTOs\SeriesDTO;
use App\Modules\CMS\Entities\Series;
use App\Modules\Support\DTOs\TopicDTO;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use Illuminate\Http\Request;

class SeriesMapper
{
    public static function entityMap(Series $series, SeriesDTO $seriesData): Series
    {
        $series->creator_id ??= $seriesData->creator->id;
        $series->title        = $seriesData->title;
        $series->content      = $seriesData->content;
        $series->status       = $seriesData->status;
        $series->is_anonymous = $seriesData->isAnonymous;
        $series->section      = $seriesData->section;
        $series->community_id = $seriesData->communityId;
        $series->entity_type  = $seriesData->relatedEntity?->getMorphClass();
        $series->entity_id    = $seriesData->relatedEntity?->getKey();

        return $series;
    }

    public static function requestMap(Request $request, User $user): TopicDTO
    {
        $seriesData = new SeriesDTO(
            $request->get('title'),
            $request->get('content'),
            $user
        );
        $seriesData->isAnonymous = (bool) $request->get('is_anonymous');
        if (null !== $request->get('section')) {
            $seriesData->section = TopicSection::from((int) $request->get('section'));
        }
        $seriesData->communityId   = null !== $request->get('community') ? (int) $request->get('community') : null;
        $seriesData->department    = null !== $request->get('department') ? (int) $request->get('department') : null;
        $seriesData->uniqueId      = $request->get('unique_id');
        $seriesData->relatedEntity = EntitiesMap::getEntity(
            $request->get('entity_type'),
            (null !== $request->get('entity_id') ? (int) $request->get('entity_id') : null)
        );

        return $seriesData;
    }
}
