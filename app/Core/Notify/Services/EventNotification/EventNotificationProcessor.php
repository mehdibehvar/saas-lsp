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

use App\Core\Notify\DTOs\EventNotificationDto;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Repositories\EventNotificationRepository;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Prettus\Validator\Exceptions\ValidatorException;

class EventNotificationProcessor
{
    private EventNotificationRepository $repository;

    public function __construct(EventNotificationRepository $repository)
    {
        $this->repository = $repository;
    }

    public function processNotifications(array $notifications): void
    {
        foreach ($notifications as $key => $notificationData) {
            if (null !== $notificationData) {
                $this->processNotification($key, $notificationData);
            }
        }
    }

    /**
     * @throws \Exception
     */
    private function processNotification(string $key, array $notificationData): void
    {
        $validatedData     = $this->validateNotificationData($notificationData, $key);
        $eventNotification = $this->getEventNotification($key);
        $coreEvent         = $this->getCoreEvent($eventNotification->event_id);

        $notification         = $this->prepareNotification($validatedData, $eventNotification);
        $validatedData['key'] = $key;
        $this->updateEventNotification($coreEvent, $notification, $validatedData);
    }

    /**
     * @param mixed $key
     *
     * @throws \Exception
     */
    private function validateNotificationData(array $notificationData, $key): Collection
    {
        $existingData = $this->getExistingNotificationData($key);

        $validator = new NotificationRequestProcessor($notificationData, $existingData);
        $validator->validate();

        return $validator->getValidatedData();
    }

    private function getExistingNotificationData(string $key): array
    {
        $eventNotification = $this->repository
            ->findByField('key', $key)->first()
        ;

        return $eventNotification ? $eventNotification->toArray() : [];
    }

    private function getEventNotification(string $key): EventNotification
    {
        return $this->repository
            ->findByField('key', $key)->first()
        ;
    }

    private function getCoreEvent(int $eventId): Event|Model
    {
        return Event::query()->find($eventId);
    }

    /**
     * @param mixed $validatedData
     *
     * @throws \Exception
     */
    private function prepareNotification($validatedData, EventNotification $eventNotification): Notification
    {
        if ($eventNotification->exists) {
            $notification = $eventNotification->notification;
        }

        $content = $this->createNotificationContent($validatedData);

        $notifyData = new NotificationData($content, [], NotificationType::EventBase);

        return resolve(NotificationCreator::class)->handle($notifyData, $notification ?? null);
    }

    private function createNotificationContent($validatedData): NotificationContent
    {
        return (new NotificationContent($validatedData->get('channels'), $validatedData->get('title')))
            ->setSubject($validatedData->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validatedData->get('payload')['mail_theme'] ?? null)
            ->setMailContent($validatedData->get('content_mail'))
            ->setSmsContent($validatedData->get('content_sms'))
            ->setAppContent($validatedData->get('content_app'))
            ->setTelegramContent($validatedData->get('content_telegram'))
        ;
    }

    /**
     * @param mixed $validatedData
     *
     * @throws ValidatorException
     */
    private function updateEventNotification(
        Event $coreEvent,
        Notification $notification,
        $validatedData,
    ): void {
        $eventNotifyData = (new EventNotificationDto())
            ->setCreatorId(auth()->user()->id)
            ->setEventId($coreEvent->id)

            ->setNotificationId($notification->id)
            ->setUserIdColumn($validatedData->get('user_id_column'))
            ->setIsActive(!empty($validatedData->get('is_active')))
            ->setCondition(BusinessEventUtil::getConditionProperties($coreEvent, $validatedData->all()))
            ->setPayload($validatedData->get('payload'))
        ;

        $this->repository->updateOrCreate(
            [
                'key' => $validatedData['key'] ?? null,
            ],
            $eventNotifyData->toArray()
        );
    }
}
