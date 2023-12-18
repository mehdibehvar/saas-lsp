<?php

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\CommandsResponder\Commands;

use App\Core\Notify\Exceptions\TelegramSenderException;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts\TelegramResponderAbstract;

class StartCommand extends TelegramResponderAbstract
{
    /**
     * @throws TelegramSenderException
     */
    public function handle()
    {
        return $this->telegramResponder->sendRawMessage(
            $this->getChatId(),
            __('Notification::telegram-webhook-handler.enter_your_phone_number'),
            [
                'keyboard'          => [
                    [
                        [
                            'text'            => __('Notification::telegram-webhook-handler.send_phone_number_reply_button'),
                            'request_contact' => true,
                            'callback_data'   => 'telegram_phone_number'
                        ]
                    ]
                ],
                'resize_keyboard'   => true,
                'one_time_keyboard' => true
            ]
        );
    }
}
