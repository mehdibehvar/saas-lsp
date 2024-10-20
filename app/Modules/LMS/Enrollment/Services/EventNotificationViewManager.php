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

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\Notify\Services\EventNotification\NotificationDataService;
use App\Core\Platform\Contracts\CustomServiceInterface;

class EventNotificationViewManager implements CustomServiceInterface
{
    public NotificationDataService $service;

    public function __construct(
        NotificationDataService $service
    ) {
        $this->service = $service;
    }

    public function handle(array $params): array
    {
        return $this->service->collectEventNotification($params);
    }
}
