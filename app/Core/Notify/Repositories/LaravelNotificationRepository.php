<?php

namespace App\Core\Notify\Repositories;

use App\Core\Notify\Entities\LaravelNotification;
use App\Repositories\BaseRepository;

class LaravelNotificationRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => 'like',
        'type' => 'like',
        'notifiable_type' => 'like',
        'notifiable_id' => '=',
        'data' => 'like',
    ];

    public function model()
    {
        return LaravelNotification::class;
    }
}
