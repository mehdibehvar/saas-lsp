<?php

namespace App\Core\General\Services\Notification\Sms;

use App\Core\General\Services\Notification\Notification;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Collection;
use \Illuminate\Notifications\Notification as LaravelNotification;

class Sms implements Notification
{
    public function send(User|Collection $via, LaravelNotification $notification, string $queue = null)
    {
        // TODO: Implement send() method.
    }
}
