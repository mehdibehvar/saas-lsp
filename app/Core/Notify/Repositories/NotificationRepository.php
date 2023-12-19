<?php

namespace App\Core\Notify\Repositories;

use App\Repositories\BaseRepository;
use App\Core\Notify\Entities\Notification;

class NotificationRepository extends BaseRepository
{
    private array $filters = [
        'visibility',
    ];

    public function model(): string
    {
        return Notification::class;
    }
}
