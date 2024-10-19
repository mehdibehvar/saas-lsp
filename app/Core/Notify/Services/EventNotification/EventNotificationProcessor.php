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
use Symfony\Component\HttpFoundation\Response;

class EventNotificationProcessor
{
    private EventNotificationRepository $eventNotificationRepository;
    public function __construct(EventNotificationRepository $eventNotificationRepository)
    {
        $this->eventNotificationRepository = $eventNotificationRepository;
    }
    public function processNotifications(array $notifications): void
    {
        foreach ($notifications as $key => $notificationData) {
            if (!is_null($notificationData)) {
                $this->processNotification($key, $notificationData);
            }
        }
    }

    /**
     * @throws \Exception
     */
    private function processNotification(string $key, array $notificationData): void
    {
        $validatedData = $this->validateNotificationData($notificationData,$key);
        $eventNotification = $this->getEventNotification($key);
        $coreEvent = $this->getCoreEvent($eventNotification->event_id);

        $notification = $this->prepareNotification($validatedData, $eventNotification);
        $validatedData['key'] = $key;
        $this->updateEventNotification($coreEvent,$notification,$validatedData,$notificationData);

    }

    /**
     * @throws \Exception
     */
    private function validateNotificationData(array $notificationData, $key): \Illuminate\Support\Collection
    {
        $existingData = $this->getExistingNotificationData($key);

        $validator = new NotificationRequestProcessor($notificationData, $existingData);
        $validator->validate();


        return $validator->getValidatedData();
    }

    private function getExistingNotificationData(string $key): array
    {
            $eventNotification = $this->eventNotificationRepository
                ->findByField('key', $key)->first();
            return $eventNotification ? $eventNotification->toArray() : [];
    }


    private function getEventNotification(string $key): EventNotification
    {
        return $this->eventNotificationRepository
            ->findByField('key', $key)->first();
    }

    private function getCoreEvent(int $eventId): Event|Model
    {
        return Event::query()->find($eventId);
    }

    private function prepareNotification($validatedData, EventNotification $eventNotification): Notification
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
            ->setUserIdColumn($validatedData->get('user_id_column'))
            ->setIsActive(!empty($validatedData->get('is_active')))
            ->setCondition(BusinessEventUtil::getConditionProperties($coreEvent, $validatedData->all()))
            ->setPayload($validatedData->get('payload'));

        $this->eventNotificationRepository->updateOrCreate(
            ['key' => $validatedData['key'] ?? null],
            $eventNotificationData->toArray()
        );
    }
}
