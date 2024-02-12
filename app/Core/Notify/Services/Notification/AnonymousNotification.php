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

namespace App\Core\Notify\Services\Notification;

use App\Core\Notify\DTOs\AnonymousNotification as AnonymousNotificationDto;
use App\Core\Notify\Enums\Channel;
use App\Core\Notify\Jobs\SendAnonymousNotificationJob;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use Exception;
use Illuminate\Support\Facades\Log;

class AnonymousNotification
{
    public static function send(AnonymousNotificationDto $anonymousNotificationDto): void
    {
        SendAnonymousNotificationJob::dispatch($anonymousNotificationDto);
    }

    public static function sendNow(AnonymousNotificationDto $data): bool
    {
        try {
            $content = $data->getContent();
            foreach ($content->getChannels() as $channel) {
                $channel = Channel::from($channel);
                NotificationSender::channel($channel->value)
                    ->send($data, $data->getChannelTemplate($channel));
            }
        } catch (Exception $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return false;
        }

        return true;
    }
}
