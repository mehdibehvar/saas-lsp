<?php

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder;

use App\Core\Notify\Exceptions\ReplyMessageNotFoundException;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts\TelegramResponderAbstract;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder\ReplyToHandlers\ReplyToSendMobileNumber;
use Throwable;

class ReplyToResponderFactory
{
    /**
     * @throws Throwable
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
            default => throw new ReplyMessageNotFoundException()
        };
    }
}
