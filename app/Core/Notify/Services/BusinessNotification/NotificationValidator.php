<?php

namespace App\Core\Notify\Services\BusinessNotification;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Database\Eloquent\Collection;

class NotificationValidator
{
    public function validateNotifications(Collection $eventNotifications, BusinessEvent $notificationEvent, Event $currentEvent): array
    {
        $validNotifications = [];

        foreach ($eventNotifications as $eventNotification) {
            $targetUser = BusinessEventUtil::getTargetUser($notificationEvent, $currentEvent, $eventNotification->user_id_column);

            if (null === $targetUser) {
                continue;
            }

            $result = BusinessEventUtil::areRequireConditionTrue($notificationEvent, $eventNotification->condition);
            if ($result) {
                $validNotifications[] = [
                    'user' => $targetUser,
                    'eventNotification' => $eventNotification,
                    'event' => $notificationEvent
                ];
            }
        }

        return $validNotifications;
    }
}
