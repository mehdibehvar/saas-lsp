<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\Notify\Services\EventNotification\NotificationDataService;
use App\Core\Platform\Contracts\CustomServiceInterface;
use Illuminate\Support\Facades\Log;

class EventNotificationViewManager implements CustomServiceInterface
{
    public NotificationDataService $service;
    public function __construct(
        NotificationDataService $service
    )
    {
        $this->service = $service;
    }

    public function handle(array $params): array
    {
        return $this->service->collectEventNotification($params);
    }
}
