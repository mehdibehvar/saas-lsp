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

namespace App\Core\Notify\Notifications\Channels;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Contracts\TelegramTemplateInterface;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Exceptions\MissingIdentifierOnlineTemplateException;
use App\Core\Notify\Exceptions\TelegramSenderException;
use App\Core\Notify\Exceptions\UserDoesNotHasTelegramAccountException;
use App\Core\Notify\Notifications\Contracts\NotificationChannelInterface;
use App\Core\Notify\Notifications\Contracts\TelegramChannelInterface;
use App\Core\Notify\Services\TelegramService\Telegram;
use App\Core\User\Entities\User;

class TelegramChannel implements NotificationChannelInterface, TelegramChannelInterface
{
    public function __construct(
        private readonly Telegram $telegramRequest
    ) {}

    /**
     * @throws MissingIdentifierOnlineTemplateException|TelegramSenderException|UserDoesNotHasTelegramAccountException
     */
    public function send(NotificationUser $notification, BaseNotificationTemplate $template): bool
    {
        return $this->sendTelegram($notification->user, $template);
    }

    /**
     * @throws TelegramSenderException
     * @throws UserDoesNotHasTelegramAccountException
     * @throws MissingIdentifierOnlineTemplateException
     */
    public function sendTelegram(User $user, TelegramTemplateInterface $template): bool
    {
        if (null === $user->telegram) {
            throw new UserDoesNotHasTelegramAccountException(__('Notification::telegram-webhook-handler.user_has_not_telegram_account'));
        }

        $this->telegramRequest->sendRawMessage($user->telegram->chat_id, $template->parse());

        return true;
    }
}
