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

namespace App\Core\Notify\Services\EventNotification;

use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

abstract class BaseNotificationJobHandler
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function processNotification($event): void
    {
        $eventContent = $this->getNotificationContent(static::getNotificationKey());
        $this->validateEvent($event);

        $parsedSmsContent  = $this->parseContent($event, $eventContent['content_sms']);
        $parsedMailContent = $this->parseContent($event, $eventContent['content_mail']);

        $channel = NotificationChannel::SMS;
        $inputs  = [
            $channel->value => $event->user->mobile,
        ];
        $content = new NotificationContent(
            [$channel->value],
            $eventContent['title']
        );

        $content = $content->setSmsContent($parsedSmsContent)
            ->setMailContent($parsedMailContent)
        ;

        $notifyData = new NotificationRecipientDto($content, $inputs);
        AnonymousNotification::send($notifyData);
    }

    abstract protected static function getNotificationKey(): string;

    protected function validateEvent($event): void
    {
        if (empty($event->user->mobile)) {
            throw new \Exception('User mobile number is missing');
        }
    }

    protected function getNotificationContent(string $key): ?array
    {
        $eventConfig = EventNotification::where('key', $key)->first();

        if (!$eventConfig || !$eventConfig->notification) {
            throw new \Exception("Notification content not found for the event key: {$key}");
        }

        return collect(NotificationContentTransformer::make(request(), $eventConfig->notification))->toArray();
    }

    protected function parseContent($event, $content): string
    {
        return TextVariableInjector::inject(
            $event->customVariables(),
            $event,
            $content
        );
    }
}
