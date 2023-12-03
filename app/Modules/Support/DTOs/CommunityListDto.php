<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class CommunityListDto implements RichCollectorDTOs
{
    private array $withCount = [];
    private array $with = [];
    private ?string $searchKey;

    public static function arguments(array $data): self
    {
        $self = new self();

        $self->withCount = $data['withCount'] ?? [];
        $self->with = $data['with'] ?? [];
        $self->searchKey = $data['s'] ?? null;

        return $self;
    }

    public function getWithCount(): array
    {
        return $this->withCount;
    }

    public function setWithCount(array $withCount): self
    {
        $this->withCount = $withCount;

        return $this;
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

    public function getSearchKey(): ?string
    {
        return $this->searchKey;
    }

    public function setSearchKey(string $searchKey): self
    {
        $this->searchKey = $searchKey;

        return $this;
    }
}
