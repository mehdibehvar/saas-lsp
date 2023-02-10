<?php

namespace App\Core\General\Services\Notification\Email;

use App\Core\General\Services\Notification\Notification;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notification as LaravelNotification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class Email implements Notification
{
    private string $queueName = 'email-notification';
    private NotificationFacade $notification;

    public function __construct()
    {
        $this->notification = new NotificationFacade();
    }

    public function send(User|Collection $via, LaravelNotification $notification, string $queue = null)
    {
        $this->notification::send($via, $notification);
    }
}
