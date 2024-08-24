<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read Notification $resource
 */
class NotificationTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $recipientCount     = $this->resource->recipients->count();
        $recipientsSentCount = $this->resource->recipients
            ->whereIn('status', [NotificationRecipientStatus::SENT, NotificationRecipientStatus::READ])
            ->count()
        ;
        $percentageNotificationCount = (int) PercentageCalculation::part($recipientsSentCount)
            ->whole($recipientCount)
            ->calculate()
        ;
        $lastSentRecipient = $this->resource->recipients
            ->sortByDesc('sent_at')
            ->first()
        ;

        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'subject' => $this->resource->subject,
            'success_count' => $this->resource->items->sum('success_count'),
            'failed_count' => $this->resource->items->sum('failed_count'),
            'visibility' => $this->resource->visibility,
            'channels' => implode(', ', $this->resource->channels),
            'status' => $this->resource->status,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
            'recipients_count' => $recipientCount,
            'recipients_sent_count' => $recipientsSentCount,
            'percentage_notification_sent' => $percentageNotificationCount,
            'last_sent_notify' => $this->resource->status->isSent() && ! empty($lastSentRecipient?->sent_at)
                ? nice_date($lastSentRecipient->sent_at, '%d %B Y H:i') : '_',
            'items' => NotificationItemTransformer::collection($this->request, $this->resource->items)
        ];
    }
}
