<?php

namespace App\Services\Notification;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notification as LaravelNotification;
use Modules\User\Entities\User;

class NotificationService implements Notification
{
    public function __construct(private string|null $notificationServiceType = null)
    {
    }

    public function send(User|Collection $via, LaravelNotification $notification, string $queue = null)
    {
        return $this->findProvider()->send($via, $notification, $queue);
    }

    public function setNotificationType(string $notificationServiceType): self
    {
        $this->notificationServiceType = NotificationServiceType::from($notificationServiceType)->value;

        return $this;
    }

    private function findProvider(): Notification
    {
        $notificationProvider = "Core\\Notification\\{$this->notificationServiceType}\\{$this->notificationServiceType}";
        if (!class_exists($notificationProvider)) {
            throw new \InvalidArgumentException('Notification Service does not exist');
        }

        return new $notificationProvider;
    }
}
