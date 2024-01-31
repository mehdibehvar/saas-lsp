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

namespace App\Core\Notify\Services\InstantNotify;

use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\InstantNotify\DTOs\ContentDto;
use App\Core\Notify\Services\InstantNotify\DTOs\TimingDto;
use App\Core\Notify\Services\Notifications\NotificationCreator;

/**
 * @property array<integer> $userIds
 */
class InstantNotify
{
    public function __construct(
        private readonly ContentDto $notificationData,
        private readonly TimingDto $timing,
        private readonly array $userIds,
    ) {
    }

    public function send(): void
    {
        $messages = $this->getMessages();
        foreach ($this->notificationData->channels as $channel) {
            $notificationChannel = NotificationChannel::from($channel);
            if (!isset($messages[$channel])) {
                continue;
            }
            $templateNotification = $notificationChannel->getNotificationTemplate();
            $templateNotification->setMessages([
                config('app.locale') => $messages[$channel],
            ]);
            $notificationDto = (new NotificationDto($templateNotification))
                ->setTitle($this->notificationData->title)
                ->setSubject($this->notificationData->mailTitle ?? '')
                ->setType($notificationChannel->getNotificationType()->name)
                ->setUsers($this->userIds)
            ;

            resolve(NotificationCreator::class)
                ->create($notificationDto, $this->timing)
            ;
        }
    }

    private function getMessages(): array
    {
        $messages = [];
        foreach ($this->notificationData->channels as $channel) {
            $messages[$channel] = match ($channel) {
                NotificationChannel::MAIL->value     => $this->notificationData->mailContent,
                NotificationChannel::SMS->value      => $this->notificationData->smsContent,
                NotificationChannel::APP->value      => $this->notificationData->appContent,
                NotificationChannel::TELEGRAM->value => $this->notificationData->telegramContent,
            };
        }

        return $messages;
    }
}
