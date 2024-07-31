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

namespace App\Modules\OKB\Mappers;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Modules\OKB\DTOs\OKBTopicDTO;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Http\Request;

class OKBTopicMapper
{
    public static function requestMap(Request $request, User $currentUser): OKBTopicDTO
    {
        $entity    = EntitiesMap::getEntity($request->get('entity_type'), (int) $request->get('entity_id'));
        $isPrivate = (bool) ($request->get('is_private') ?? false);
        $topicData = new OKBTopicDTO(
            creator: $currentUser,
            categoryId: (int) $request->get('category'),
            superTypeId: (int) $request->get('super_type'),
            title: $request->get('title'),
            content: $request->get('content'),
        );
        $topicData->entity   = $entity;
        $topicData->isPublic = !$isPrivate;

        return $topicData;
    }

    public static function entityMap(OKBTopic $topic, OKBTopicDTO $topicData): OKBTopic
    {
        $topic->creator()->associate($topicData->creator);
        if (null !== $topicData->entity) {
            $topic->entity()->associate($topicData->entity);
        }
        $topic->super_type_id = $topicData->superTypeId;
        $topic->title         = $topicData->title;
        $topic->content       = $topicData->content;
        $topic->is_public     = $topicData->isPublic;

        return $topic;
    }
}
