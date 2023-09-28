<?php

namespace App\Core\Notification\Listeners;

use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notification\Entities\NotificationMessage;
use App\Core\Notification\Notifications\BusinessEventNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Notification;

class NotificationSender implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(BusinessEvent $notificationEvent)
    {
        $currentEvent = BusinessEventUtil::getEvent(get_class($notificationEvent));
        if (!$currentEvent) {
            return;
        }

        if (!BusinessEventUtil::validateEntityVarName($notificationEvent)) {
            return;
        }

        $eventEntity = BusinessEventUtil::getEntity($notificationEvent);
        $notificationMessages = NotificationMessage::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where(function (Builder $query) use ($eventEntity) {
                $query->whereNull('entity_type')
                    ->when($eventEntity, function (Builder $query) use ($eventEntity) {
                        $query->orWhere(function (Builder $query) use ($eventEntity) {
                            $query->where('entity_type', '=', $eventEntity->getMorphClass())
                                ->where('entity_id', '=', $eventEntity->getKey());
                        });
                    });
            })
            ->where('is_active', '=', 1)
            ->get();

        foreach ($notificationMessages as $notificationMessage) {
            $targetUser = BusinessEventUtil::getTargetUser($notificationEvent, $currentEvent, $notificationMessage->user_id_column);
            if (!$targetUser) {
                continue;
            }

            if (!BusinessEventUtil::areRequireConditionTrue($notificationEvent, $notificationMessage->condition)) {
                continue;
            }

            Notification::send($targetUser, new BusinessEventNotification($notificationEvent, $notificationMessage));
        }
    }
}
