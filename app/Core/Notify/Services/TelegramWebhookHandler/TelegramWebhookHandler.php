<?php

namespace App\Core\Notify\Services\TelegramWebhookHandler;

use App\Core\User\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Core\Notify\Exceptions\CommandNotFoundException;
use App\Core\Notify\Exceptions\ReplyMessageNotFoundException;
use App\Core\Notify\Exceptions\TelegramSenderException;
use App\Core\Notify\Services\TelegramService\Telegram;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\CommandsResponder\CommandResponderFactory;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder\ReplyToResponderFactory;
use App\Core\Notify\Traits\TelegramWebhookTrait;
use Throwable;

class TelegramWebhookHandler
{
    use TelegramWebhookTrait;

    public function __construct(
        private readonly Telegram $telegram,
        private readonly UserRepository $repository,
        private readonly Request $webhookRequest
    ) {
    }


    public function handle()
    {
        $chatId = $this->getChatId();

        try {
            if ($this->isReplyToMessage()) {
                return ReplyToResponderFactory::factory($this->getReplyToMessage())->handle();
            }

            return CommandResponderFactory::factory($this->getMessageText())->handle();
        } catch (TelegramSenderException $exception) {
            Log::critical($exception->getTraceAsString());
        } catch (ReplyMessageNotFoundException|CommandNotFoundException|Throwable $exception) {
            return $this->telegram->sendUnknownMessage($chatId);
        }
    }
}
