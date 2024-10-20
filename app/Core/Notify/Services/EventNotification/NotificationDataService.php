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

namespace App\Core\Notify\Services\EventNotification;

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Transformers\EventTransformer;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Repositories\EventNotificationRepository;
use App\Transformers\EnumTransformer;

class NotificationDataService
{
    public EventNotificationRepository $repository;

    public function __construct(
        EventNotificationRepository $repository
    ) {
        $this->repository = $repository;
    }

    public function collectEventNotification(array $notificationKeys): array
    {
        $request = request();
        $result  = [];

        foreach ($notificationKeys as $notificationKey) {
            $eventNotification = $this->repository->findByField('key', $notificationKey)->first();

            $event = $eventNotification->event;

            $eventData                   = (new EventTransformer($request))->transform($event);
            $eventData['condition_data'] = $eventNotification->condition;
            $notificationData            = self::transformNotification($eventNotification->notification, $request);

            $result[$notificationKey] = array_merge($eventData, $notificationData);
        }

        return $result;
    }

    private static function transformNotification($notification, $request): array
    {
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::activeChannels())
            ->toArray()
        ;

        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray()
        ;

        $notificationData = $notification instanceof Notification
            ? collect(NotificationContentTransformer::make($request, $notification))->toArray()
            : null;

        return [
            'notificationChannels' => $notificationChannels,
            'mailThemes'           => $mailThemes,
            'notification'         => $notificationData,
        ];
    }
}
