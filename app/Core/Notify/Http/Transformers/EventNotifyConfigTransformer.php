<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read EventNotifyConfig $resource
 */
class EventNotifyConfigTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->resource->id,
            'event_name_en' => $this->resource->event->name_en,
            'event_name_fa' => $this->resource->event->name_fa,
            'title' => $this->resource->title,
            'text_color' => $this->resource->is_active ? 'text-success' : 'text-danger',
            'status' => $this->resource->is_active ? 'فعال' : 'غیرفعال',
            'morphClass'       => $this->resource->getMorphClass(),
            'channels'         => $this->resource->channels_value,
            'content_sms'      => $this->resource->sms_content,
            'content_mail'     => $this->resource->email_content,
            'content_telegram' => $this->resource->telegram_content,
            'content_app'      => $this->resource->app_content,
            'mail_title'       => $this->resource->mail_title,
            'mail_theme'       => $this->resource->mail_theme,
        ];
    }
}
