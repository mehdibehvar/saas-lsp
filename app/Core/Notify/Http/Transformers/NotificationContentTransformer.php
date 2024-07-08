<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationChannel;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read Notification $resource
 */
class NotificationContentTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $this->resource->loadMissing(['items']);

        return [
            'id' => $this->resource->id,
            'channels' => $this->resource->channels,
            'title' => $this->resource->title,
            'subject' => $this->resource->subject ?? '',
            'morphClass' => $this->resource->getMorphClass(),
            'content_sms' => $this->resource->items
                ->where('channel', '=', NotificationChannel::SMS)
                ->first()
                ->message ?? '',
            'content_mail' => $this->resource->items
                ->where('channel', '=', NotificationChannel::EMAIL)
                ->first()
                ->message ?? '',
            'content_telegram' => $this->resource->items
                ->where('channel', '=', NotificationChannel::TELEGRAM)
                ->first()
                ->message ?? '',
            'content_app' => $this->resource->items
                ->where('channel', '=', NotificationChannel::INAPP)
                ->first()
                ->message ?? '',
            'mail_title' => $this->resource->items
                    ->where('channel', '=', NotificationChannel::EMAIL)
                    ->first()
                    ->payload['mail_title'] ?? '',
            'mail_theme' => $this->resource->items
                    ->where('channel', '=', NotificationChannel::EMAIL)
                    ->first()
                    ->payload['mail_theme'] ?? '',
        ];
    }
}
