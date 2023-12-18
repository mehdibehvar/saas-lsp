<?php

namespace App\Core\Notify\Http\Controllers\API\V1\Webhooks;

use App\Core\Notify\Services\TelegramWebhookHandler\TelegramWebhookHandler;
use Throwable;

class TelegramWebhookController
{
    public function __construct(private readonly TelegramWebhookHandler $handler)
    {
    }

    /**
     * @throws Throwable
     */
    public function handle()
    {
        return $this->handler->handle();
    }
}
