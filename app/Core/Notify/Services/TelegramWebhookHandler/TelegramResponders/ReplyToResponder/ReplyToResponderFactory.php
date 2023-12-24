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

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder;

use App\Core\Notify\Exceptions\ReplyMessageNotFoundException;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts\TelegramResponderAbstract;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder\ReplyToHandlers\ReplyToSendMobileNumber;

class ReplyToResponderFactory
{
    /**
     * @throws \Throwable
     * @throws ReplyMessageNotFoundException
     */
    public static function factory(string $replyMessages): TelegramResponderAbstract
    {
        return app(static::getHandler($replyMessages));
    }

    /**
     * @throws ReplyMessageNotFoundException
     */
    private static function getHandler(string $replyMessages): string
    {
        return match ($replyMessages) {
            __('Notification::telegram-webhook-handler.enter_your_phone_number') => ReplyToSendMobileNumber::class,
            default                                                              => throw new ReplyMessageNotFoundException()
        };
    }
}
