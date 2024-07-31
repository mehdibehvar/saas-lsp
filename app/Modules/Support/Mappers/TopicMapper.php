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

namespace App\Modules\Support\Mappers;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Modules\Support\DTOs\TopicDTO;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use Illuminate\Http\Request;

class TopicMapper
{
    public static function entityMap(Topic $topic, TopicDTO $topicData): Topic
    {
        $topic->creator_id ??= $topicData->creator->id;
        $topic->title        = $topicData->title;
        $topic->content      = $topicData->content;
        $topic->status       = $topicData->status;
        $topic->is_anonymous = $topicData->isAnonymous;
        $topic->section      = $topicData->section;
        $topic->community_id = $topicData->communityId;
        $topic->entity_type  = $topicData->relatedEntity?->getMorphClass();
        $topic->entity_id    = $topicData->relatedEntity?->getKey();

        return $topic;
    }

    public static function requestMap(Request $request, User $user): TopicDTO
    {
        $topicData = new TopicDTO(
            $user,
            $request->get('title'),
            $request->get('content'),
        );
        $topicData->isAnonymous = (bool) $request->get('is_anonymous');
        if (null !== $request->get('section')) {
            $topicData->section = TopicSection::from((int) $request->get('section'));
        }
        $topicData->communityId   = null !== $request->get('community') ? (int) $request->get('community') : null;
        $topicData->department    = null !== $request->get('department') ? (int) $request->get('department') : null;
        $topicData->uniqueId      = $request->get('unique_id');
        $topicData->relatedEntity = EntitiesMap::getEntity(
            $request->get('entity_type'),
            (null !== $request->get('entity_id') ? (int) $request->get('entity_id') : null)
        );

        return $topicData;
    }
}
