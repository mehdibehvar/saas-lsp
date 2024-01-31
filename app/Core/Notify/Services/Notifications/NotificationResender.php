<?php

namespace App\Core\Notify\Services\Notifications;

use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Http\Resources\API\V1\NotificationUserResource;
use App\Core\Notify\Jobs\SendNotificationJob;

class NotificationResender
{
    public function __construct(
        private readonly StatusManager $statusManager
    ) {
    }

    public function resend(NotificationUser $notificationUser)
    {
        // $notificationUser->isLastTryTimePast() ||
        if ($notificationUser->isReachToMaxTryCount()) {
            return NotificationUserResource::make($notificationUser);
        }

        $this->statusManager->setRetryToSendStatus($notificationUser->id);
        SendNotificationJob::dispatch($notificationUser, $notificationUser->template);
        $notificationUser->fresh(['notification']);

        return NotificationUserResource::make($notificationUser);
    }
}
