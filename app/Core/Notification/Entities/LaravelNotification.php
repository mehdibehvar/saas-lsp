<?php

namespace App\Core\Notification\Entities;

use Illuminate\Notifications\DatabaseNotification;

class LaravelNotification extends DatabaseNotification
{
    protected $table = 'laravel_notifications';

    protected $guarded = [
        'id'
    ];

    protected $casts = [
        'data' => 'array'
    ];

    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
}
