<?php

namespace App\Core\Notify\Listeners;

use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Enums\NotificationChannels;
use App\Core\Notify\Services\NotificationService\NotificationService;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\Entities\NotificationMessage;
use App\Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;

class BusinessEventNotifier implements ShouldQueue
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
            $targetUser = BusinessEventUtil::getTargetUser(
                $notificationEvent,
                $currentEvent,
                $notificationMessage->user_id_column
            );
            if (!$targetUser) {
                continue;
            }

            if (!BusinessEventUtil::areRequireConditionTrue($notificationEvent, $notificationMessage->condition)) {
                continue;
            }

            $this->createNotification($notificationEvent, $notificationMessage, $targetUser);
        }
    }

    private function createNotification(
        BusinessEvent       $notificationEvent,
        NotificationMessage $notificationMessage,
        User                $user,
    ): void
    {
        foreach ($notificationMessage->channels as $channel) {
            $notificationChannel = NotificationChannels::from($channel);
            if ($notificationChannel->needsMobile() && !$user->hasMobile()) {
                continue;
            }
            if ($notificationChannel->isMail() && !$user->hasEmail()) {
                continue;
            }
            $templateNotification = $notificationChannel->getNotificationTemplate();
            $templateNotification->setMessages([
                config('app.locale') => $this->getMessage($notificationEvent, $notificationMessage, $notificationChannel)
            ]);
            $notificationDto = (new NotificationDto($templateNotification))
                ->setTitle($notificationMessage->title)
                ->setSubject($notificationMessage->payload['mail_title'] ?? '')
                ->setType($notificationChannel->getNotificationType()->name)
                ->setUsers([$user->id]);

            resolve(NotificationService::class)
                ->createNotification($notificationDto);
        }
    }

    private function getMessage(
        BusinessEvent        $notificationEvent,
        NotificationMessage  $notificationMessage,
        NotificationChannels $notificationChannel
    ): string
    {
        $message = match ($notificationChannel) {
            NotificationChannels::MAIL => $notificationMessage->content_mail,
            NotificationChannels::SMS => $notificationMessage->content_sms,
            NotificationChannels::APP => $notificationMessage->content_app,
            NotificationChannels::TELEGRAM => $notificationMessage->content_telegram,
        };

        return $this->compileMessage($notificationEvent, $message);
    }

    private function compileMessage(
        BusinessEvent $notificationEvent,
        string $message
    )
    {
        $customVariables = BusinessEventUtil::getCustomVariables($notificationEvent);
        foreach ($customVariables as $key => $callback) {
            if (!is_callable($callback)) {
                continue;
            }
            $message = str_replace("#$key#", $callback($notificationEvent), $message);
        }

        return $message;
    }
}
