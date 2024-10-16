<?php

namespace App\Core\Notify\DTOs;

use Illuminate\Contracts\Support\Arrayable;

class EventNotificationDto  implements Arrayable
{
    private int $creatorId;
    private int $eventId;
    private int $notificationId;
    private string $entityType;
    private int $entityId;
    private string $userIdColumn;
    private bool $isActive;
    private array $condition;
    private array $payload;

    public function setCreatorId(int $creatorId): self
    {
        $this->creatorId = $creatorId;
        return $this;
    }

    public function getCreatorId(): int
    {
        return $this->creatorId;
    }

    public function setEventId(int $eventId): self
    {
        $this->eventId = $eventId;
        return $this;
    }

    public function getEventId(): int
    {
        return $this->eventId;
    }

    public function setNotificationId(int $notificationId): self
    {
        $this->notificationId = $notificationId;
        return $this;
    }

    public function getNotificationId(): int
    {
        return $this->notificationId;
    }

    public function setEntityType(string $entityType): self
    {
        $this->entityType = $entityType;
        return $this;
    }

    public function getEntityType(): string
    {
        return $this->entityType;
    }

    public function setEntityId(int $entityId): self
    {
        $this->entityId = $entityId;
        return $this;
    }

    public function getEntityId(): int
    {
        return $this->entityId;
    }

    public function setUserIdColumn(string $userIdColumn): self
    {
        $this->userIdColumn = $userIdColumn;
        return $this;
    }

    public function getUserIdColumn(): string
    {
        return $this->userIdColumn;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;
        return $this;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function setCondition(array $condition): self
    {
        $this->condition = $condition;
        return $this;
    }

    public function getCondition(): array
    {
        return $this->condition;
    }

    public function setPayload(array $payload): self
    {
        $this->payload = $payload;
        return $this;
    }

    public function getPayload(): array
    {
        return $this->payload;
    }
    public function toArray(): array
    {
        return [
            'creator_id' => $this->creatorId,
            'event_id' => $this->eventId,
            'notification_id' => $this->notificationId,
            'entity_type' => $this->entityType ?? null,
            'entity_id' => $this->entityId ?? null,
            'user_id_column' => $this->userIdColumn,
            'is_active' => $this->isActive,
            'condition' => $this->condition,
            'payload' => $this->payload,
        ];
    }
}
