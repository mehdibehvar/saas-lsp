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

namespace App\Core\Notify\Services\TelegramWebhookHandler;

use App\Core\Notify\Exceptions\CommandNotFoundException;
use App\Core\Notify\Exceptions\ReplyMessageNotFoundException;
use App\Core\Notify\Exceptions\TelegramSenderException;
use App\Core\Notify\Services\TelegramService\Telegram;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\CommandsResponder\CommandResponderFactory;
use App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\ReplyToResponder\ReplyToResponderFactory;
use App\Core\Notify\Traits\TelegramWebhookTrait;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookHandler
{
    use TelegramWebhookTrait;

    public function __construct(
        private readonly Telegram $telegram,
        private readonly UserRepository $repository,
        private readonly Request $webhookRequest
    ) {}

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
        } catch (CommandNotFoundException|ReplyMessageNotFoundException|\Throwable $exception) {
            return $this->telegram->sendUnknownMessage($chatId);
        }
    }
}
