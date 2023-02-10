<?php

namespace App\Core\General\Services\Notification;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Collection;
use \Illuminate\Notifications\Notification as LaravelNotification;

interface Notification
{
    public function send(User|Collection $via, LaravelNotification $notification, string $queue = null);
}
