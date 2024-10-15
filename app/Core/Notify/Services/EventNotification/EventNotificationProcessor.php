<?php

namespace App\Core\Notify\Services\EventNotification;

use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Validators\NotificationMessageValidator;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Database\Eloquent\Model;

class EventNotificationProcessor
{
    public function processNotifications(array $notifications): void
    {
        foreach ($notifications as $id => $notificationData) {
            if (!is_null($notificationData)) {
                $this->processNotification($id, $notificationData);
            }
        }
    }
    private function processNotification(int $id, array $notificationData)
    {
        $validatedData = $this->validateNotificationData($notificationData);
        $eventNotification = $this->getEventNotification($id);
        $coreEvent = $this->getCoreEvent($validatedData->get('id'));

        $notification = $this->prepareNotification($validatedData, $eventNotification);

        $this->updateEventNotification($eventNotification, $coreEvent, $notification, $validatedData, $notificationData);

    }

    private function validateNotificationData(array $notificationData): NotificationMessageValidator
    {
        return NotificationMessageValidator::validateOrFail($notificationData);
    }

    private function getEventNotification(int $id): EventNotification
    {
        return EventNotification::find($id);
    }

    private function getCoreEvent(int $eventId): Event|Model
    {
        return Event::query()->find($eventId);
    }

    private function prepareNotification($validatedData, EventNotification $eventNotification)
    {
        if ($eventNotification->exists) {
            $notification = $eventNotification->notification;
        }

        $content = $this->createNotificationContent($validatedData);

        $notificationDataTrans = new NotificationData($content, [], NotificationType::EventBase);

        return resolve(NotificationCreator::class)->handle($notificationDataTrans, $notification ?? null);
    }

    private function createNotificationContent($validatedData): NotificationContent
    {
        return (new NotificationContent($validatedData->get('channels'), $validatedData->get('title')))
            ->setSubject($validatedData->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validatedData->get('payload')['mail_theme'] ?? null)
            ->setMailContent($validatedData->get('content_mail'))
            ->setSmsContent($validatedData->get('content_sms'))
            ->setAppContent($validatedData->get('content_app'))
            ->setTelegramContent($validatedData->get('content_telegram'));
    }

    private function updateEventNotification(
        EventNotification $eventNotification,
        Event $coreEvent,
        Notification $notification,
        $validatedData,
        array $notificationData
    ) {
        $eventNotification->creator_id = auth()->user()->id;
        $eventNotification->event_id = $coreEvent->id;
        $eventNotification->notification_id = $notification->id;
        $eventNotification->entity_type = $validatedData->get('entity_type');
        $eventNotification->entity_id = $validatedData->get('entity_id');
        $eventNotification->user_id_column = $validatedData->get('user_id_column');
        $eventNotification->is_active = !empty($validatedData->get('is_active'));
        $eventNotification->condition = BusinessEventUtil::getConditionProperties($coreEvent, $notificationData);
        $eventNotification->payload = $validatedData->get('payload');
        $eventNotification->save();
    }
}
