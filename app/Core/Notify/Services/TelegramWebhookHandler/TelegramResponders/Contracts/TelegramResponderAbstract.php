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

namespace App\Core\Notify\Services\TelegramWebhookHandler\TelegramResponders\Contracts;

use App\Core\Notify\Services\TelegramService\Telegram;
use App\Core\Notify\Traits\TelegramWebhookTrait;
use Illuminate\Http\Request;

abstract class TelegramResponderAbstract
{
    use TelegramWebhookTrait;

    public function __construct(
        protected Request $webhookRequest,
        protected Telegram $telegramResponder
    ) {}

    abstract public function handle();
}
