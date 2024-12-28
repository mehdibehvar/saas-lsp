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

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\TimingType;
use App\Core\Notify\Jobs\PrepareNotificationJob;
use App\Core\Notify\Mappers\NotificationContentMapper;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Utilities\Recipient;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class EventNotificationService
{
    public function __construct(
        private readonly Request $request,
        private readonly NotificationCreator $notificationCreator,
    ) {
    }

    public function storeNotification(NotificationContent $notificationContent): Notification
    {
        $notificationData = new NotificationData(
            content   : $notificationContent,
            recipients: [],
            type      : NotificationType::EventBase
        );

        return $this->notificationCreator->handle($notificationData);
    }

    public function sendNotifications(
        EventNotification $eventNotification,
        BusinessEvent $businessEvent,
        Collection $targetUsers,
        int $delayInMinute = 0,
    ): void {
        $notificationContent = NotificationContentMapper::DTOMap(
            $eventNotification->notification,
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

        foreach ($eventNotification->notification->items as $notificationItem) {
            PrepareNotificationJob::dispatch(
                $eventNotification->notification,
                $notificationItem,
                $notificationData,
            );
        }
    }

    private function getRecipients(NotificationContent $content, Collection $targetUsers): array
    {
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
