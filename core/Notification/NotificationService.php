<?php

namespace Services\Notification;


class NotificationService implements Notification
{
    public function __construct(private string|null $notificationServiceType = null)
    {
    }

    public function send(string|array $via, array $data = [], string $queue = null)
    {
        return $this->findProvider()->send($via, $data, $queue);
    }

    public function setNotificationType(string $notificationServiceType): self
    {
        $this->notificationServiceType = NotificationServiceType::from($notificationServiceType)->value;

        return $this;
    }

    private function findProvider(): Notification
    {
        $notificationProvider = "Services\\Notification\\{$this->notificationServiceType}\\{$this->notificationServiceType}";
        if (!class_exists($notificationProvider)) {
            throw new \InvalidArgumentException('Notification Service does not exist');
        }

        return new $notificationProvider;
    }
}
