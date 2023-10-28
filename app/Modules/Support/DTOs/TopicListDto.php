<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class TopicListDto implements RichCollectorDTOs
{
    private ?string $s;
    private ?string $entityType;
    private ?int $entityId;
    private ?int $userId;
    private ?string $status;
    private ?bool $mine;
    private ?array $filter;
    private ?int $per_page;

    public static function fromRequest(array $data): self
    {
        $self = new self();

        $self->s = $data['s'] ?? null;
        $self->entityType = $data['entity_type'] ?? null;
        $self->entityId = $data['entity_id'] ?? null;
        $self->userId = $data['user_id'] ?? null;
        $self->status = $data['status'] ?? null;
        $self->mine = $data['mine'] ?? null;
        $self->filter = json_decode($data['filter'] ?? '', true) ?? [];
        $self->per_page = $data['per_page'] ?? null;

        return $self;
    }

    public function setS(string $s): void
    {
        $this->s = $s;
    }

    public function setEntityType(string $entityType): void
    {
        $this->entityType = $entityType;
    }

    public function setEntityId(int $entityId): void
    {
        $this->entityId = $entityId;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setMine(bool $mine): void
    {
        $this->mine = $mine;
    }

    public function setFilter(array $filter): void
    {
        $this->filter = $filter;
    }

    public function setPerPage(int $per_page): void
    {
        $this->per_page = $per_page;
    }

    public function getS(): ?string
    {
        return $this->s;
    }

    public function getEntityType(): ?string
    {
        return $this->entityType;
    }

    public function getEntityId(): ?int
    {
        return $this->entityId;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getMine(): ?bool
    {
        return $this->mine;
    }

    public function getFilter(): ?array
    {
        return $this->filter;
    }

    public function getPerPage(): ?int
    {
        return $this->per_page;
    }
}
