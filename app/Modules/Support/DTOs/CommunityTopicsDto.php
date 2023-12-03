<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class CommunityTopicsDto implements RichCollectorDTOs
{
    private int $id;
    private ?string $filterBy;
    private int $perPage;
    private int $page;

    public static function arguments(array $data): self
    {
        $self = new self();

        $self->id = $data['id'];
        $self->filterBy = $data['filter_by'] ?? null;
        $self->perPage = $data['per_page'] ?? config('pagination.default_per_page');
        $self->page = $data['page'] ?? 1;

        return $self;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getFilterBy(): ?string
    {
        return $this->filterBy;
    }

    public function setFilterBy(string $filterBy): self
    {
        $this->filterBy = $filterBy;

        return $this;
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function setPerPage(int $perPage): self
    {
        $this->perPage = $perPage;

        return $this;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): self
    {
        $this->page = $page;

        return $this;
    }
}
