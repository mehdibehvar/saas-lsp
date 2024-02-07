<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\MassNotificationStatus;
use App\Core\Notify\Enums\NotificationStatus;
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
            ->whereIn('status', [NotificationStatus::SENT, NotificationStatus::READ])
            ->count();
        $percentageNotificationCount = PercentageCalculation::part($notifiersSentCount)
            ->whole($notifiersCount)
            ->calculate();
        $lastSentNotifier = $this->resource->notifiers
            ->whereNotNull('sent_at')
            ->sortByDesc('sent_at')
            ->first();

        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'subject' => $this->resource->subject,
            'message' => $this->resource->message,
            'success_count' => $this->resource->success_count,
            'failed_count' => $this->resource->failed_count,
            'visibility' => $this->resource->visibility,
            'type' => $this->resource->type,
            'status' => $this->resource->status,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
            'notifiers_count' => $notifiersCount,
            'notifiers_sent_count' => $notifiersSentCount,
            'percentage_notification_sent' => $percentageNotificationCount,
            'last_sent_notifier' => $notifiersSentCount == $notifiersCount
                ? nice_date($lastSentNotifier->sent_at, '%d %B Y H:i') : '_',
            'status' => $notifiersSentCount == 0 ? MassNotificationStatus::Pending->toPersian()
                : (
                    $notifiersSentCount == $notifiersCount
                    ? MassNotificationStatus::Sending->toPersian()
                    : MassNotificationStatus::Sent->toPersian()
                ),
        ];
    }
}
