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
use App\Core\Notify\DTOs\EventNotificationDTO;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Entities\Notification;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;

class EventNotificationMapper
{
    public static function entityMap(
        EventNotification $eventNotification,
        EventNotificationDTO $notificationData
    ): EventNotification {
        $eventNotification->creator_id      = $notificationData->creatorId;
        $eventNotification->event_id        = $notificationData->eventId;
        $eventNotification->notification_id = $notificationData->notificationId;
        $eventNotification->entity_type     = $notificationData->entityType;
        $eventNotification->entity_id       = $notificationData->entityId;
        $eventNotification->user_id_column  = $notificationData->userIdColumn;
        $eventNotification->is_active       = $notificationData->isActive;
        $eventNotification->condition       = $notificationData->conditions;
        $eventNotification->payload         = $notificationData->payload;

        return $eventNotification;
    }

    public static function requestMap(
        array|Request $request,
        User $creator,
        Notification $notification,
        Event $event,
        ?string $name = null,
    ): EventNotificationDTO {
        $request = $request instanceof Request ? $request : new Request($request);

        $data = new EventNotificationDTO(
            creatorId:      $creator->id,
            eventId:        $event->id,
            notificationId: $notification->id,
            userIdColumn:   $request->get('user_id_column'),
            isActive:       !empty($request->get('is_active')),
            entityType:     $request->get('entity_type'),
            entityId:       $request->get('entity_id'),
            conditions:     ActionConditions::getEventProperties($event, $request),
            payload:        $request->get('payload'),
        );
        $data->name = $name;

        return $data;
    }
}
