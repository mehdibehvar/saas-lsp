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

use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\Channels\TelegramChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\TelegramTemplateInterface;
use App\Core\Notify\Services\Notification\Exceptions\MissingIdentifierOnlineTemplateException;
use App\Core\Notify\Services\Telegram\Exceptions\TelegramSenderException;
use App\Core\Notify\Services\Telegram\Exceptions\UserDoesNotHasTelegramAccountException;
use App\Core\Notify\Services\Telegram\Telegram;
use App\Core\Notify\Utilities\Recipient;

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
        NotificationRecipient|NotificationRecipientDto $notification,
        BaseNotificationTemplate $template
    ): bool {
        $template->setRecipientData(
            Recipient::getRecipientData($notification)
        );

        if ($notification instanceof NotificationRecipient) {
            return $this->sendTelegram($notification, $template);
        }

        $this->telegramRequest->sendRawMessage($notification->getTelegramChatId(), $template->protectedParse());

        return true;
    }

    /**
     * @throws TelegramSenderException
     * @throws UserDoesNotHasTelegramAccountException
     * @throws MissingIdentifierOnlineTemplateException
     */
    public function sendTelegram(
        NotificationRecipient|NotificationRecipientDto $notification,
        TelegramTemplateInterface $template
    ): bool {
        if (null === $notification->telegram_chat_id) {
            throw new UserDoesNotHasTelegramAccountException(
                __('Notification::telegram-webhook-handler.user_has_not_telegram_account')
            );
        }

        $this->telegramRequest->sendRawMessage($notification->telegram_chat_id, $template->parse());

        return true;
    }
}
