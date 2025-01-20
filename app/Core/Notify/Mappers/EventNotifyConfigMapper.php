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
use App\Core\General\Services\BusinessEvent\EventFetcher;
use App\Core\Notify\DTOs\EventNotifyConfigDTO;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Services\EventNotifyConfig\EventNotifyConfigCollection;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class EventNotifyConfigMapper
{
    public static function entityMap(
        EventNotifyConfig $eventNotifyConfig,
        EventNotifyConfigDTO $notificationData
    ): EventNotifyConfig {
        $eventNotifyConfig->creator_id ??= $notificationData->creatorId;
        $eventNotifyConfig->title          = $notificationData->title;
        $eventNotifyConfig->event_id       = $notificationData->eventId;
        $eventNotifyConfig->entity_type    = $notificationData->entityType;
        $eventNotifyConfig->entity_id      = $notificationData->entityId;
        $eventNotifyConfig->user_id_column = $notificationData->userIdColumn;
        $eventNotifyConfig->is_active      = $notificationData->isActive;
        $eventNotifyConfig->condition      = $notificationData->conditions;
        $eventNotifyConfig->payload        = $notificationData->payload;

        return $eventNotifyConfig;
    }

    public static function requestMap(
        Request $request,
        User $creator,
        Event $event,
        ?string $name = null,
    ): EventNotifyConfigDTO {
        $data = new EventNotifyConfigDTO(
            creatorId: $creator->id,
            title: $request->get('title'),
            eventId: $event->id,
            userIdColumn: $request->get('user_id_column'),
        );
        $data->name            = $name;
        $data->channels        = $request->get('channels') ?? [];
        $data->entityType      = $request->get('entity_type');
        $data->entityId        = $request->get('entity_id');
        $data->isActive        = !empty($request->get('is_active'));
        $data->conditions      = ActionConditions::getEventProperties($event, $request);
        $data->payload         = $request->get('payload')          ?? [];
        $data->contentMail     = $request->get('content_mail')     ?? '';
        $data->contentTelegram = $request->get('content_telegram') ?? '';
        $data->contentApp      = $request->get('content_app')      ?? '';
        $data->contentSms      = $request->get('content_sms')      ?? '';

        return $data;
    }

    public static function requestMapToCollection(
        Request $request,
        Collection $events
    ): EventNotifyConfigCollection {
        $notifications  = $request->get('notifications');
        $dataCollection = new EventNotifyConfigCollection();
        foreach ($notifications as $eventNotifyName => $data) {
            $event = $events->get($data['event']);
            if (!EventFetcher::isValid($event)) {
                continue;
            }

            $dataCollection->put(
                $eventNotifyName,
                self::requestMap(
                    request: new Request($data),
                    creator: $request->user(),
                    event  : $event,
                    name   : $eventNotifyName,
                )
            );
        }

        return $dataCollection;
    }
}
