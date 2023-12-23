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
                'keyboard' => [
                    [
                        [
                            'text'            => __('Notification::telegram-webhook-handler.send_phone_number_reply_button'),
                            'request_contact' => true,
                            'callback_data'   => 'telegram_phone_number',
                        ],
                    ],
                ],
                'resize_keyboard'   => true,
                'one_time_keyboard' => true,
            ]
        );
    }
}
