<?php

namespace App\Core\Notify\Services\BusinessNotification;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\Repositories\EventNotificationRepository;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;


class BusinessNotification
{
    public function __construct(
        private readonly NotificationValidator $notificationValidator,
        private readonly NotificationDispatcher $notificationDispatcher,
        private readonly EventNotificationRepository $eventNotificationRepository
    ) {
    }
    public function handle(BusinessEvent $businessEvent): void
    {
        $currentEvent = BusinessEventUtil::getEvent(\get_class($businessEvent));
        if (null === $currentEvent || !BusinessEventUtil::validateEntityVarName($businessEvent)) {
            return;
        }

        $eventEntity = BusinessEventUtil::getEntity($businessEvent);
        $eventNotifications = $this->eventNotificationRepository->getNotifications($currentEvent, $eventEntity);

        $validNotifications = $this->notificationValidator->validateNotifications($eventNotifications, $businessEvent, $currentEvent);

        foreach ($validNotifications as $validNotification) {
            $this->notificationDispatcher->dispatchNotifications(
                $validNotification['user'],
                $validNotification['eventNotification'],
                $validNotification['event']
            );
        }
    }
}
