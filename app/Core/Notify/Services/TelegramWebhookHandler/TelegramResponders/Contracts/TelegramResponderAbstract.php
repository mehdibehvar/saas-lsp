<?php

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts;

use Illuminate\Http\Request;
use App\Core\Notify\Services\TelegramService\Telegram;
use App\Core\Notify\Traits\TelegramWebhookTrait;

abstract class TelegramResponderAbstract
{
    use TelegramWebhookTrait;

    public function __construct(
        protected Request $webhookRequest,
        protected Telegram $telegramResponder
    ) {
    }

    abstract public function handle();
}
