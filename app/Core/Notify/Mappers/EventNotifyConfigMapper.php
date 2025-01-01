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

namespace App\Core\Notify\Mappers;

use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\Notify\DTOs\EventNotifyConfigDTO;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;

class EventNotifyConfigMapper
{
    public static function entityMap(
        EventNotifyConfig    $eventNotifyConfig,
        EventNotifyConfigDTO $notificationData
    ): EventNotifyConfig {
        $eventNotifyConfig->creator_id      ??= $notificationData->creatorId;
        $eventNotifyConfig->title           = $notificationData->title;
        $eventNotifyConfig->event_id        = $notificationData->eventId;
        $eventNotifyConfig->entity_type     = $notificationData->entityType;
        $eventNotifyConfig->entity_id       = $notificationData->entityId;
        $eventNotifyConfig->user_id_column  = $notificationData->userIdColumn;
        $eventNotifyConfig->is_active       = $notificationData->isActive;
        $eventNotifyConfig->condition       = $notificationData->conditions;
        $eventNotifyConfig->payload         = $notificationData->payload;

        return $eventNotifyConfig;
    }

    public static function requestMap(
        array|Request $request,
        User $creator,
        Event $event,
        ?string $name = null,
    ): EventNotifyConfigDTO {
        $request = $request instanceof Request ? $request : new Request($request);

        $data = new EventNotifyConfigDTO(
            creatorId:      $creator->id,
            title:          $request->get('title'),
            eventId:        $event->id,
            userIdColumn:   $request->get('user_id_column'),
            isActive:       !empty($request->get('is_active')),
            entityType:     $request->get('entity_type'),
            entityId:       $request->get('entity_id'),
            conditions:     ActionConditions::getEventProperties($event, $request),
            payload:        $request->get('payload') ?? [],
        );
        $data->name = $name;

        return $data;
    }
}
