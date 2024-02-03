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

namespace App\Core\Notify\Services\Telegram;

use App\Core\Notify\Services\Telegram\Exceptions\TelegramSenderException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class Telegram
{
    private PendingRequest $http;

    public function __construct()
    {
        $token      = config('notification.telegram_bot_token');
        $this->http = Http::baseUrl('https://api.telegram.org/bot' . $token . '/');
    }

    /**
     * @throws TelegramSenderException
     */
    public function sendRawMessage(int|string $chatId, string $text, array $replyMarkup = [])
    {
        $data = [
            'chat_id' => $chatId,
            'text'    => $text,
        ];

        if (\count($replyMarkup)) {
            $data['reply_markup'] = json_encode($replyMarkup);
        }

        $response = $this->http->get('sendMessage', $data);
        if (false === $response->json('ok')) {
            throw new TelegramSenderException('Error code: ' . $response->json('error_code') . ' with \'' . $response->json('description') . '\' message.');
        }

        return $response->json();
    }

    /**
     * @throws TelegramSenderException
     */
    public function sendUnknownMessage(int|string $chatId)
    {
        return $this->sendRemoveKeyBoardMessage(
            $chatId,
            __('Notification::telegram-webhook-handler.unknown_message')
        );
    }

    /**
     * @throws TelegramSenderException
     */
    public function sendRemoveKeyBoardMessage(int|string $chatId, string $text)
    {
        return $this->sendRawMessage($chatId, $text, [
            'remove_keyboard' => true,
        ]);
    }
}
