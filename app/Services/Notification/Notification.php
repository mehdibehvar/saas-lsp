<?php

namespace App\Services\Notification;

use Illuminate\Database\Eloquent\Collection;
use Modules\User\Entities\User;
use \Illuminate\Notifications\Notification as LaravelNotification;

interface Notification
{
    public function send(User|Collection $via, LaravelNotification $notification, string $queue = null);
}
