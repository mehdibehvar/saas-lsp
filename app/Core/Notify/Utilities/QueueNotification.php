<?php

namespace App\Core\Notify\Utilities;

use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Jobs\SendNotificationJob;
use App\Core\Notify\Services\Notifications\StatusManager;

class QueueNotification
{
    public static function createAQueue(
        StatusManager $statusManager,
        NotificationUser $notificationUser
    ): void {
        SendNotificationJob::dispatch($notificationUser, $notificationUser->template);
        $statusManager->setQueuedStatus($notificationUser->id);
    }
}
