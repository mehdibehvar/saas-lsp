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
