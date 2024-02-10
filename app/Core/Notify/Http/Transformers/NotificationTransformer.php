<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationUserStatus;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read Notification $resource
 */
class NotificationTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $notifiersCount     = $this->resource->notifiers->count();
        $notifiersSentCount = $this->resource->notifiers
            ->whereIn('status', [NotificationUserStatus::SENT, NotificationUserStatus::READ])
            ->count()
        ;
        $percentageNotificationCount = PercentageCalculation::part($notifiersSentCount)
            ->whole($notifiersCount)
            ->calculate()
        ;
        $lastSentNotifier = $this->resource->notifiers
            ->sortByDesc('sent_at')
            ->first()
        ;
        $channels = array_column(
            $this->resource->items->pluck('channel')->toArray(),
            'value'
        );

        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'subject' => $this->resource->subject,
            'success_count' => $this->resource->items->sum('success_count'),
            'failed_count' => $this->resource->items->sum('failed_count'),
            'visibility' => $this->resource->visibility,
            'channels' => implode(',', $channels),
            'status' => $this->resource->status,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
            'notifiers_count' => $notifiersCount,
            'notifiers_sent_count' => $notifiersSentCount,
            'percentage_notification_sent' => $percentageNotificationCount,
            'last_sent_notifier' => $this->resource->status->isSent()
                ? nice_date($lastSentNotifier->sent_at, '%d %B Y H:i') : '_',
            'status' => $this->resource->status->toPersian(),
            'items' => NotificationItemTransformer::collection($this->request, $this->resource->items)
        ];
    }
}
