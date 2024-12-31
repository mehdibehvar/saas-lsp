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

namespace App\Core\Notify\Services\EventNotifyConfig;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\TimingType;
use App\Core\Notify\Mappers\NotifyContentMapper;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Utilities\Recipient;
use Illuminate\Support\Collection;

class EventNotifyConfigSender
{
    public function __construct(
        private readonly NotificationCreator $notificationCreator,
    ) {
    }

    public function dispatch(
        EventNotifyConfig $eventNotifyConfig,
        BusinessEvent     $businessEvent,
        Collection        $targetUsers,
        int               $delayInMinute = 0,
    ): Notification {
        $notificationContent = NotifyContentMapper::fromEventNotifyConfig(
            $eventNotifyConfig,
            $businessEvent
        );
        $recipients       = $this->getRecipients($notificationContent, $targetUsers);
        $notificationData = new NotificationData(
            content   : $notificationContent,
            recipients: $recipients,
            type      : NotificationType::EventBase
        );

        if ($delayInMinute > 0) {
            $notificationData->setTiming(
                NotificationTiming::resolved(
                    TimingType::SpecialDate,
                    now()->addMinutes($delayInMinute)
                )
            );
        }

        return resolve(NotificationCreator::class)
            ->handle($notificationData)
        ;
    }

    private function getRecipients(
        NotifyContent $content,
        Collection    $targetUsers
    ): array {
        if ($targetUsers->isEmpty()) {
            return [];
        }

        $recipients = [];
        foreach ($targetUsers as $targetUser) {
            $recipients[] = new NotificationRecipientDto(
                $content,
                Recipient::getRecipientDataFromUser($targetUser)
            );
        }

        return $recipients;
    }
}
