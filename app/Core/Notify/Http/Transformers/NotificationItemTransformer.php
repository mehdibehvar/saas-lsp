<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\Notify\Entities\NotificationItem;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read NotificationItem $resource
 */
class NotificationItemTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $lastSentRecipient = $this->resource->recipients
            ->sortByDesc('sent_at')
            ->first()
        ;

        return [
            'id' => $this->resource->id,
            'success_count' => $this->resource->success_count,
            'failed_count' => $this->resource->failed_count,
            'message' => $this->resource->message,
            'channel' => $this->resource->channel,
            'payload' => $this->resource->payload,
            'sent_at' => $this->resource->status->isSent() && ! empty($lastSentRecipient?->sent_at)
                ? nice_date($lastSentRecipient->sent_at, '%d %B Y H:i') : '_',
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
