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

namespace App\Core\Notify\Http\Controllers\API\V1\Webhooks;

use App\Core\Notify\Services\TelegramWebhookHandler\TelegramWebhookHandler;

class TelegramWebhookController
{
    public function __construct(
        private readonly TelegramWebhookHandler $handler
    ) {}

    /**
     * @throws \Throwable
     */
    public function handle()
    {
        return $this->handler->handle();
    }
}
