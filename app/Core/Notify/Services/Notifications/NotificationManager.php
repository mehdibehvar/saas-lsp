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

namespace App\Core\Notify\Services\Notifications;

use App\Core\Notify\Services\Notifications\Channels\EmailChannel;
use App\Core\Notify\Services\Notifications\Channels\InAppChannel;
use App\Core\Notify\Services\Notifications\Channels\SMSChannel;
use App\Core\Notify\Services\Notifications\Channels\TelegramChannel;
use App\Core\Notify\Services\Notifications\Contracts\Channels\NotificationChannelInterface;
use Illuminate\Support\Manager;

class NotificationManager extends Manager
{
    public function channel(string $channel = null)
    {
        return $this->driver($channel);
    }

    public function getDefaultDriver(): NotificationChannelInterface|string
    {
        return config('notification.default_channel');
    }

    public function createSmsDriver(): NotificationChannelInterface
    {
        return app(SMSChannel::class);
    }

    public function createInAppDriver(): NotificationChannelInterface
    {
        return app(InAppChannel::class);
    }

    public function createEmailDriver(): NotificationChannelInterface
    {
        return app(EmailChannel::class);
    }

    public function createTelegramDriver(): NotificationChannelInterface
    {
        return app(TelegramChannel::class);
    }
}
