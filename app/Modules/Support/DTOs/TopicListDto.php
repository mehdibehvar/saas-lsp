<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class TopicListDto implements RichCollectorDTOs
{
    private ?string $searchKeyword;
    private ?string $entityType;
    private ?int $entityId;
    private ?int $userId;
    private ?string $status;
    private ?bool $mine;
    private ?array $filter;
    private ?int $per_page;
    private array $with = [];
    public static function argument(array $data): self
    {
        $self = new self();

        $self->searchKeyword = $data['s'] ?? null;
        $self->entityType = $data['entity_type'] ?? null;
        $self->entityId = $data['entity_id'] ?? null;
        $self->userId = $data['user_id'] ?? null;
        $self->status = $data['status'] ?? null;
        $self->mine = $data['mine'] ?? null;
        $self->filter = json_decode($data['filter'] ?? '', true) ?? [];
        $self->per_page = $data['per_page'] ?? null;
        $self->with = json_decode($data['with'] ?? '', true) ?? [];

        return $self;
    }

    public function setSearchKey(string $keyword): self
    {
        $this->searchKeyword = $keyword;

        return $this;
    }

    public function setEntityType(string $entityType): self
    {
        $this->entityType = $entityType;

        return $this;
    }

    public function setEntityId(int $entityId): self
    {
        $this->entityId = $entityId;

        return $this;
    }

    public function setUserId(int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function setMyTopics(bool $mine): self
    {
        $this->mine = $mine;

        return $this;
    }

    public function setFilter(array $filter): self
    {
        $this->filter = $filter;

        return $this;
    }

    public function setPerPage(int $per_page): self
    {
        $this->per_page = $per_page;

        return $this;
    }

    public function getSearchKeyword(): ?string
    {
        return $this->searchKeyword;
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

    public function getMyTopics(): ?bool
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

    public function getWith(): array
    {
        return $this->with;
    }

    public function setWith(array $with): self
    {
        $this->with = $with;

        return $this;
    }
}
