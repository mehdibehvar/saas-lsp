<?php

namespace Services\Notification;


class NotificationService implements Notification
{
    public function __construct(private NotificationServiceType|null $notificationServiceType)
    {

    }

    public function send(string|array $via, array $data = [], string $queue = null)
    {
        return $this->findProvider()->send($via, $data, $queue);
    }

    public function setNotificationType(NotificationServiceType $notificationServiceType): self
    {
        $this->notificationServiceType = $notificationServiceType;

        return $this;
    }

    private function findProvider(): Notification
    {
        $notificationProvider = "Services\\Notification\\{$this->notificationServiceType->value}\\{$this->notificationServiceType->value}";
        if (!class_exists($notificationProvider)) {
            throw new \InvalidArgumentException('Notification Service does not exist');
        }

        return new $notificationProvider;
    }
}
