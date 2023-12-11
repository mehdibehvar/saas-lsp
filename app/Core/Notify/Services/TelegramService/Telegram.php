<?php

namespace App\Core\Notify\Services\TelegramService;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use App\Core\Notify\Exceptions\TelegramSenderException;

class Telegram
{
    private PendingRequest $http;

    /**
     */
    public function __construct()
    {
        $token = config('Notification.telegram_bot_token');
        $this->http = Http::baseUrl('https://api.telegram.org/bot' . $token . '/');
    }

    /**
     * @throws TelegramSenderException
     */
    public function sendRawMessage(int|string $chatId, string $text, array $replyMarkup = [])
    {
        $data = [
            'chat_id' => $chatId,
            'text'    => $text
        ];

        if (count($replyMarkup)) {
            $data['reply_markup'] = json_encode($replyMarkup);
        }

        $response = $this->http->get('sendMessage', $data);
        if ($response->json('ok') === false) {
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
            'remove_keyboard' => true
        ]);
    }

}
