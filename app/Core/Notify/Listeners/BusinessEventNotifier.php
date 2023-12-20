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

namespace App\Core\Notify\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Entities\NotificationMessage;
use App\Core\Notify\Enums\NotificationChannels;
use App\Core\Notify\Services\NotificationService\NotificationService;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;

class BusinessEventNotifier implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function handle(BusinessEvent $notificationEvent): void
    {
        $currentEvent = BusinessEventUtil::getEvent(\get_class($notificationEvent));
        if (null === $currentEvent || !BusinessEventUtil::validateEntityVarName($notificationEvent)) {
            return;
        }

        $eventEntity          = BusinessEventUtil::getEntity($notificationEvent);
        $notificationMessages = $this->getNotifications($currentEvent, $eventEntity);

        $this->sendNotifications($notificationMessages, $notificationEvent, $currentEvent);
    }

    private function getNotifications(
        Event $currentEvent,
        ?Model $eventEntity
    ): Collection {
        return NotificationMessage::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where(static function (Builder $query) use ($eventEntity): void {
                $query->whereNull('entity_type')
                    ->when($eventEntity, static function (Builder $query) use ($eventEntity): void {
                        $query->orWhere(static function (Builder $query) use ($eventEntity): void {
                            $query->where('entity_type', '=', $eventEntity->getMorphClass())
                                ->where('entity_id', '=', $eventEntity->getKey())
                            ;
                        });
                    })
                ;
            })
            ->where('is_active', '=', 1)
            ->get()
        ;
    }

    private function sendNotifications(
        Collection $notificationMessages,
        BusinessEvent $notificationEvent,
        Event $currentEvent
    ): void {
        foreach ($notificationMessages as $notificationMessage) {
            $targetUser = BusinessEventUtil::getTargetUser(
                $notificationEvent,
                $currentEvent,
                $notificationMessage->user_id_column
            );
            if (null === $targetUser) {
                continue;
            }

            $result = BusinessEventUtil::areRequireConditionTrue(
                $notificationEvent,
                $notificationMessage->condition
            );
            if (!$result) {
                continue;
            }

            $this->createNotification($notificationEvent, $notificationMessage, $targetUser);
        }
    }

    private function createNotification(
        BusinessEvent $notificationEvent,
        NotificationMessage $notificationMessage,
        User $user,
    ): void {
        foreach ($notificationMessage->channels as $channel) {
            $notificationChannel = NotificationChannels::from($channel);
            if ($this->isPossibleToSendNotification($notificationChannel, $user)) {
                continue;
            }
            $templateNotification = $notificationChannel->getNotificationTemplate();
            $templateNotification->setMessages([
                config('app.locale') => $this->getMessage($notificationEvent, $notificationMessage, $notificationChannel),
            ]);
            $notificationDto = (new NotificationDto($templateNotification))
                ->setTitle($notificationMessage->title)
                ->setSubject($notificationMessage->payload['mail_title'] ?? '')
                ->setType($notificationChannel->getNotificationType()->name)
                ->setUsers([$user->id])
            ;

            resolve(NotificationService::class)
                ->createNotification($notificationDto)
            ;
        }
    }

    private function getMessage(
        BusinessEvent $notificationEvent,
        NotificationMessage $notificationMessage,
        NotificationChannels $notificationChannel
    ): string {
        $message = match ($notificationChannel) {
            NotificationChannels::MAIL     => $notificationMessage->content_mail,
            NotificationChannels::SMS      => $notificationMessage->content_sms,
            NotificationChannels::APP      => $notificationMessage->content_app,
            NotificationChannels::TELEGRAM => $notificationMessage->content_telegram,
        };

        return $this->compileMessage($notificationEvent, $message);
    }

    private function compileMessage(
        BusinessEvent $notificationEvent,
        string $message
    ): string {
        $customVariables = BusinessEventUtil::getCustomVariables($notificationEvent);
        foreach ($customVariables as $key => $callback) {
            if (!\is_callable($callback)) {
                continue;
            }
            $message = str_replace("#{$key}#", $callback($notificationEvent), $message);
        }

        return $message;
    }

    private function isPossibleToSendNotification(
        NotificationChannels $notificationChannel,
        User $user
    ): bool {
        return $notificationChannel->needsMobile() && !$user->hasMobile()
            || $notificationChannel->isMail()      && !$user->hasEmail();
    }
}
