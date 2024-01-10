<?php

declare(strict_types=1);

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

use App\Models\BaseModel;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Entities\NotificationMessage;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\NotificationService\NotificationService;
use App\Core\Notify\Utilities\NotificationChecker;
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
        if ($currentEvent === null || ! BusinessEventUtil::validateEntityVarName($notificationEvent)) {
            return;
        }

        $eventEntity = BusinessEventUtil::getEntity($notificationEvent);
        $notificationMessages = $this->getNotifications($currentEvent, $eventEntity);

        $this->sendNotifications($notificationMessages, $notificationEvent, $currentEvent);
    }

    private function getNotifications(
        Event $currentEvent,
        BaseModel|Model|null $eventEntity
    ): Collection {
        return NotificationMessage::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where(static function (Builder $query) use ($eventEntity): void {
                $query->whereNull('entity_type')
                    ->when($eventEntity, static function (Builder $query) use ($eventEntity): void {
                        $query->orWhere(static function (Builder $query) use ($eventEntity): void {
                            $query->where('entity_type', '=', $eventEntity->getMorphClass())
                                ->where('entity_id', '=', $eventEntity->getKey());
                        });
                    });
            })
            ->where('is_active', '=', 1)
            ->get();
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
            if ($targetUser === null) {
                continue;
            }

            $result = BusinessEventUtil::areRequireConditionTrue(
                $notificationEvent,
                $notificationMessage->condition
            );
            if (! $result) {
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
            $notificationChannel = NotificationChannel::from($channel);
            if (! NotificationChecker::isPossibleToSendNotification($notificationChannel, $user)) {
                continue;
            }
            $templateNotification = $notificationChannel->getNotificationTemplate();
            $templateNotification->setMessages([
                config('app.locale') => $this->getMessage(
                    $notificationEvent,
                    $notificationMessage,
                    $notificationChannel
                ),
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
        BusinessEvent $notificationEvent,
        NotificationMessage $notificationMessage,
        NotificationChannel $notificationChannel
    ): string {
        $message = match ($notificationChannel) {
            NotificationChannel::MAIL => $notificationMessage->content_mail,
            NotificationChannel::SMS => $notificationMessage->content_sms,
            NotificationChannel::APP => $notificationMessage->content_app,
            NotificationChannel::TELEGRAM => $notificationMessage->content_telegram,
        };

        return BusinessEventUtil::applyCustomVariables($notificationEvent, $message);
    }
}
