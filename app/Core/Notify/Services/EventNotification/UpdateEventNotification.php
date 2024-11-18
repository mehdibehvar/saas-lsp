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

namespace App\Core\Notify\Services\EventNotification;

use App\Core\Notify\DTOs\EventNotificationDTO;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Mappers\EventNotificationMapper;

class UpdateEventNotification
{
    public function execute(
        EventNotification $eventNotification,
        EventNotificationDTO $notificationData
    ): EventNotification {
        $eventNotification = EventNotificationMapper::entityMap($eventNotification, $notificationData);
        $eventNotification->save();

        return $eventNotification;
    }
}
