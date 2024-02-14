<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\Notify\Entities\MassNotification;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read MassNotification $resource
 */
class MassNotificationTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->resource->id,
            'creator' => $this->resource->creator,
            'send_to' => $this->resource->send_to,
            'reject_for' => $this->resource->reject_for,
            'type' => $this->resource->type,
            'send_group_count' => $this->resource->send_group_count,
            'send_group_delay' => $this->resource->send_group_delay,
            'start_at' => $this->resource->start_at,
            'created_at' => $this->resource->created_at,
            'notification' => NotificationTransformer::make($this->request, $this->resource->notification),
            'notificationContent' => NotificationContentTransformer::make($this->request, $this->resource->notification),
        ];
    }
}
