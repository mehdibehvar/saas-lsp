<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\Notify\Entities\EventNotification;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read EventNotification $resource
 */
class EventNotificationTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->resource->id,
            'event_name_en' => $this->resource->event->name_en,
            'event_name_fa' => $this->resource->event->name_fa,
            'title' => $this->resource->notification->title,
            'channels' => implode(', ', $this->resource->notification->channels),
            'text_color' => $this->resource->is_active ? 'text-success' : 'text-danger',
            'status' => $this->resource->is_active ? 'فعال' : 'غیرفعال',
        ];
    }
}
