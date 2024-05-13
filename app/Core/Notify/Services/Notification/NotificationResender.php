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

namespace App\Core\Notify\Services\Notification;

use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Http\Resources\API\V1\NotificationUserResource;
use App\Core\Notify\Jobs\SendNotificationJob;

class NotificationResender
{
    public function __construct(
        private readonly StatusUpdater $statusUpdater
    ) {
    }

    public function resend(NotificationRecipient $notificationRecipient)
    {
        if ($notificationRecipient->isLastTryTimePast() || $notificationRecipient->isReachToMaxTryCount()) {
            return NotificationUserResource::make($notificationRecipient);
        }

        $this->statusUpdater->toTryingToSend($notificationRecipient->id);
        SendNotificationJob::dispatch($notificationRecipient, $notificationRecipient->template);
        $notificationRecipient->fresh(['notification']);

        return NotificationUserResource::make($notificationRecipient);
    }
}
