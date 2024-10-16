<?php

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
use Prettus\Validator\Exceptions\ValidatorException;

class EventNotificationProcessor
{
    private EventNotificationRepository $eventNotificationRepository;
    public function __construct(EventNotificationRepository $eventNotificationRepository)
    {
        $this->eventNotificationRepository = $eventNotificationRepository;
    }
    public function processNotifications(array $notifications): void
    {
        foreach ($notifications as $id => $notificationData) {
            if (!is_null($notificationData)) {
                $this->processNotification($id, $notificationData);
            }
        }
    }

    /**
     * @throws \Exception
     */
    private function processNotification(int $id, array $notificationData)
    {
        $validatedData = $this->validateNotificationData($notificationData,$id);
        $eventNotification = $this->getEventNotification($id);
        $coreEvent = $this->getCoreEvent($eventNotification->event_id);

        $notification = $this->prepareNotification($validatedData, $eventNotification);

        $this->updateEventNotification( $coreEvent, $notification, $validatedData, $notificationData);

    }

    /**
     * @throws \Exception
     */
    private function validateNotificationData(array $notificationData, $id): \Illuminate\Support\Collection
    {
        $existingData = $this->getExistingNotificationData($id);

        $validator = new NotificationRequestProcessor($notificationData, $existingData);
        $validator->validate();


        return $validator->getValidatedData();
    }

    private function getExistingNotificationData(?int $id): array
    {
        if ($id) {
            $eventNotification = EventNotification::find($id);
            return $eventNotification ? $eventNotification->toArray() : [];
        }

        return [];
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

    /**
     * @throws ValidatorException
     */
    private function updateEventNotification(
        Event $coreEvent,
        Notification $notification,
        $validatedData,
        array $notificationData
    ) {
        $eventNotificationData = (new EventNotificationDto())
            ->setCreatorId(auth()->user()->id)
            ->setEventId($coreEvent->id)
            ->setNotificationId($notification->id)
//            ->setEntityType($validatedData->get('entity_type'))
//            ->setEntityId($validatedData->get('entity_id'))
            ->setUserIdColumn($validatedData->get('user_id_column'))
            ->setIsActive(!empty($validatedData->get('is_active')))
            ->setCondition(BusinessEventUtil::getConditionProperties($coreEvent, $validatedData->all()))
            ->setPayload($validatedData->get('payload'));

        $this->eventNotificationRepository->updateOrCreate(
            ['id' => $notificationData['id'] ?? null],
            $eventNotificationData->toArray()
        );
    }
}
