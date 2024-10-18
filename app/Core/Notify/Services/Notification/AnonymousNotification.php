<?php

declare(strict_types=1);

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

use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Jobs\SendAnonymousNotificationJob;
use Exception;
use Illuminate\Support\Facades\Log;

class AnonymousNotification
{
    public static function send(NotificationRecipientDto $recipientNotificationDto): void
    {
        Log::info((string)$recipientNotificationDto->getDelay());
        SendAnonymousNotificationJob::dispatch($recipientNotificationDto)
            ->delay(now()->addMinutes($recipientNotificationDto->getDelay()));
    }

    public static function sendNow(NotificationRecipientDto $data): bool
    {
        try {
            $content = $data->getContent();
            foreach ($content->getChannels() as $channel) {
                $channel = NotificationChannel::from($channel);
                NotificationSender::channel($channel->value)
                    ->send($data, $data->getChannelTemplate($channel));
            }
        } catch (Exception $exception) {
            Log::error($exception->getMessage(), [
                'api_key_env' => env('SMS_API_KEY'),
                'api_key_config' => config('services.sms.api_key'),
                'api_key_settings' => setting('_env_sms_api_key'),
                'sender' => config('services.sms.sender'),
                'pattern' => config('services.sms.pattern'),
                'channel' => $channel->value,
                'inputs' => $data->getInputs(),
            ]);

            return false;
        }

        return true;
    }
}
