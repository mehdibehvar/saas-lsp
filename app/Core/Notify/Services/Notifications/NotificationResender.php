<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
