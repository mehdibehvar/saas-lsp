<?php

namespace App\Modules\CMS\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class PostListDTO implements RichCollectorDTOs
{
    private array $with = [];
    private array $filter = [];
    private array $params = [];
    private ?string $orderBy;
    private ?int $perPage;
    private array $columns = [];
    private ?string $as;

    public static function fromRequest($data): self
    {
        $self = new self();
        $self->with = json_decode($data['with'] ?? '', true) ?? [];
        $self->filter = json_decode($data['filter'] ?? '', true) ?? [];
        $self->params = json_decode($data['params'] ?? '', true) ?? [];
        $self->orderBy = $data['order_by'] ?? null;
        $self->perPage = $data['per_page'] ?? null;
        $columns = json_decode($data['columns'] ?? '', true) ?? [];
        $self->columns = !empty($columns) ? $columns : ['*'];
        $self->as = $data['as'] ?? 'list';

        return $self;
    }

    public function getWith(): array
    {
        return $this->with;
    }

    public function setWith(array $with): void
    {
        $this->with = $with;
    }

    public function getFilter(): array
    {
        return $this->filter;
    }

    public function setFilter(array $filter): void
    {
        $this->filter = $filter;
    }

    public function getParams(): array
    {
        return $this->params;
    }

    public function setParams(array $params): void
    {
        $this->params = $params;
    }

    public function getOrderBy(): ?string
    {
        return $this->orderBy;
    }

    public function setOrderBy(?string $orderBy): void
    {
        $this->orderBy = $orderBy;
    }

    public function getPerPage(): ?int
    {
        return $this->perPage;
    }

    public function setPerPage(?int $perPage): void
    {
        $this->perPage = $perPage;
    }

    public function getColumns(): array
    {
        return $this->columns;
    }

    public function setColumns(array $columns): void
    {
        $this->columns = $columns;
    }

    public function getAs(): ?string
    {
        return $this->as;
    }

    public function setAs(?string $as): void
    {
        $this->as = $as;
    }
}
