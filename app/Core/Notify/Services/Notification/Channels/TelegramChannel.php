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

namespace App\Core\Notify\Services\Notification\Channels;

use App\Core\Notify\DTOs\AnonymousNotification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\Channels\TelegramChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\TelegramTemplateInterface;
use App\Core\Notify\Services\Notification\Exceptions\MissingIdentifierOnlineTemplateException;
use App\Core\Notify\Services\Telegram\Exceptions\TelegramSenderException;
use App\Core\Notify\Services\Telegram\Exceptions\UserDoesNotHasTelegramAccountException;
use App\Core\Notify\Services\Telegram\Telegram;
use App\Core\User\Entities\User;

class TelegramChannel implements NotificationChannelInterface, TelegramChannelInterface
{
    public function __construct(
        private readonly Telegram $telegramRequest
    ) {
    }

    /**
     * @throws MissingIdentifierOnlineTemplateException|TelegramSenderException|UserDoesNotHasTelegramAccountException
     */
    public function send(
        AnonymousNotification|NotificationUser $notification,
        BaseNotificationTemplate               $template
    ): bool {
        if ($notification instanceof NotificationUser) {
            return $this->sendTelegram($notification->user, $template);
        }

        $chatId = $notification->getInput();
        $this->telegramRequest->sendRawMessage($chatId, $template->protectedParse());

        return true;
    }

    /**
     * @throws TelegramSenderException
     * @throws UserDoesNotHasTelegramAccountException
     * @throws MissingIdentifierOnlineTemplateException
     */
    public function sendTelegram(User $user, TelegramTemplateInterface $template): bool
    {
        if (null === $user->telegram) {
            throw new UserDoesNotHasTelegramAccountException(
                __('Notification::telegram-webhook-handler.user_has_not_telegram_account')
            );
        }

        $this->telegramRequest->sendRawMessage($user->telegram->chat_id, $template->parse());

        return true;
    }
}
