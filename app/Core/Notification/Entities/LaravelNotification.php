<?php

namespace App\Core\Notification\Entities;

use Illuminate\Notifications\DatabaseNotification;

class LaravelNotification extends DatabaseNotification
{
    protected $table = 'laravel_notifications';
}
