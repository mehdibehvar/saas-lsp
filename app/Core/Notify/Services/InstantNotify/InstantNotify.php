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

use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\Channel;
use App\Core\Notify\Services\Notification\NotificationCreator;

/**
 * @property array<integer> $userIds
 */
class InstantNotify
{
    public function __construct(
        private readonly NotificationContent $content,
        private readonly NotificationTiming  $timing,
        private readonly array               $userIds,
    ) {
    }

    public function send(): void
    {
        $messages = $this->content->getMessages();
        foreach ($this->content->getChannels() as $channel) {
            $notifyChannel = Channel::from($channel);
            if (!isset($messages[$channel])) {
                continue;
            }
            $templateNotification = $notifyChannel->getDefaultTemplate(
                $this->content->getMailTheme()
            );
            $templateNotification->setMessages([
                config('app.locale') => $messages[$channel],
            ]);
            $notificationDto = (new NotificationData($templateNotification))
                ->setTitle($this->content->getTitle())
                ->setSubject($this->content->getSubject() ?? '')
                ->setType($notifyChannel->getNotificationType()->name)
                ->setUsers($this->userIds)
            ;

            resolve(NotificationCreator::class)
                ->create($notificationDto, $this->timing)
            ;
        }
    }


}
