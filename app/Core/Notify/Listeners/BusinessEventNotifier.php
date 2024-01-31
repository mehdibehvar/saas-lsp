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
use App\Core\Notify\DTOs\EmailTheme;
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Entities\NotificationMessage;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\Notifications\NotificationCreator;
use App\Core\Notify\Utilities\NotificationChecker;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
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

        $this->validateNotifications($notificationMessages, $notificationEvent, $currentEvent);
    }

    private function getNotifications(
        Event $currentEvent,
        null|BaseModel|Model $eventEntity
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
            ->where('is_active', '=', true)
            ->get()
        ;
    }

    private function validateNotifications(
        Collection $notificationMessages,
        BusinessEvent $notificationEvent,
        Event $currentEvent
    ): void {
        /** @var NotificationMessage $notificationMessage */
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

            $this->createNotifications(
                $targetUser,
                $notificationMessage,
                $this->getMessages($notificationEvent, $notificationMessage),
            );
        }
    }

    private function createNotifications(
        User $user,
        NotificationMessage $notificationMessage,
        array $messages,
    ): void {
        foreach ($notificationMessage->channels as $channel) {
            if (!isset($messages[$channel])) {
                continue;
            }
            $notificationChannel = NotificationChannel::from($channel);
            if (!NotificationChecker::isPossibleToSendNotification($notificationChannel, $user)) {
                continue;
            }
            $theme    = $notificationMessage->payload['mail_theme'] ?? null;
            $template = $notificationChannel->getNotificationTemplate(EmailTheme::from($theme));
            $template->setMessages([
                config('app.locale') => $messages[$channel],
            ]);
            $notificationDto = (new NotificationDto($template))
                ->setTitle($notificationMessage->title)
                ->setSubject($notificationMessage->mailTitle)
                ->setType($notificationChannel->getNotificationType()->name)
                ->setUsers([$user->id])
            ;

            resolve(NotificationCreator::class)
                ->create($notificationDto)
            ;
        }
    }

    private function getMessages(
        BusinessEvent $notificationEvent,
        NotificationMessage $notificationMessage
    ): array {
        $messages = [];
        foreach ($notificationMessage->channels as $channel) {
            $notificationChannel = NotificationChannel::from($channel);

            $message = match ($notificationChannel) {
                NotificationChannel::MAIL     => $notificationMessage->content_mail,
                NotificationChannel::SMS      => $notificationMessage->content_sms,
                NotificationChannel::APP      => $notificationMessage->content_app,
                NotificationChannel::TELEGRAM => $notificationMessage->content_telegram,
            };

            $messages[$channel] = BusinessEventUtil::applyCustomVariables($notificationEvent, $message);
        }

        return $messages;
    }
}
