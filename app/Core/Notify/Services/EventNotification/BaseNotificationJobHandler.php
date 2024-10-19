<?php

namespace App\Core\Notify\Services\EventNotification;

use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Entities\EventNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;

abstract class BaseNotificationJobHandler
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    abstract protected static function getNotificationKey(): string;

    public function processNotification($event): void
    {
        $eventContent = $this->getNotificationContent(static::getNotificationKey());
        $this->validateEvent($event);

        $parsedSmsContent = $this->parseContent($event, $eventContent['content_sms']);
        $parsedMailContent = $this->parseContent($event, $eventContent['content_mail']);

        $channel = NotificationChannel::SMS;
        $inputs = [$channel->value => $event->user->mobile];
        $content = new NotificationContent(
            [$channel->value],
            $eventContent['title']
        );

        $content = $content->setSmsContent($parsedSmsContent)
            ->setMailContent($parsedMailContent);

        $notifyData = new NotificationRecipientDto($content, $inputs);
        AnonymousNotification::send($notifyData);
    }

    protected function validateEvent($event): void
    {
        if (empty($event->user->mobile)) {
            throw new \RuntimeException("User mobile number is missing");
        }
    }

    protected function getNotificationContent(string $key): ?array
    {
        $eventConfig = EventNotification::where('key', $key)->first();

        if (!$eventConfig || !$eventConfig->notification) {
            throw new \RuntimeException("Notification content not found for the event key: {$key}");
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
