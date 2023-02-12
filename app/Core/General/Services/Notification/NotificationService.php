<?php

namespace App\Core\General\Services\Notification;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notification as LaravelNotification;

class NotificationService implements Notification
{
    private string $defaultQueue = 'notification';

    public function __construct(private ?NotificationServiceType $notificationServiceType = null)
    {
    }

    public function send(User|Collection $via, LaravelNotification $notification, string $queue = null)
    {
        return $this->findProvider()->send($via, $notification, $queue ?? $this->defaultQueue);
    }

    public function sendViaAllChannels(User|Collection $via, LaravelNotification $notification, string $queue = null)
    {

    }

    public function setNotificationType(NotificationServiceType $notificationServiceType): self
    {
        $this->notificationServiceType = NotificationServiceType::from($notificationServiceType->value);

        return $this;
    }

    private function findProvider(): Notification
    {
        $notificationProvider = "App\\Services\\Notification\\{$this->notificationServiceType->value}\\{$this->notificationServiceType->value}";
        if (!class_exists($notificationProvider)) {
            throw new \InvalidArgumentException('Notification Service does not exist');
        }

        return new $notificationProvider;
    }
}
