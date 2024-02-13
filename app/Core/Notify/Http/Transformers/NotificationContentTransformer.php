<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\Channel;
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
            'channels' => $this->resource->channels,
            'title' => $this->resource->title,
            'subject' => $this->resource->subject,
            'content_sms' => $this->resource->items
                ->where('channel', '=', Channel::SMS)
                ->first()
                ->message ?? '',
            'content_mail' => $this->resource->items
                ->where('channel', '=', Channel::EMAIL)
                ->first()
                ->message ?? '',
            'content_telegram' => $this->resource->items
                ->where('channel', '=', Channel::TELEGRAM)
                ->first()
                ->message ?? '',
            'content_app' => $this->resource->items
                ->where('channel', '=', Channel::INAPP)
                ->first()
                ->message ?? '',
            'mail_title' => $this->resource->items
                    ->where('channel', '=', Channel::EMAIL)
                    ->first()
                    ->payload['mail_title'] ?? '',
            'mail_theme' => $this->resource->items
                    ->where('channel', '=', Channel::EMAIL)
                    ->first()
                    ->payload['mail_theme'] ?? '',
        ];
    }
}
