<?php

namespace App\Modules\CMS\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class PostParamDTO implements RichCollectorDTOs
{
    private ?string $s;
    private ?array $with;
    private ?int $byCategory;
    private ?bool $isFeatured;
    private string|array|null $type;
    private ?string $status;
    private array $columns;
    private ?int $count;
    private ?int $perPage;
    private ?int $page;
    private ?string $orderBy;
    private ?string $dir;
    private string $responseKeyAs;

    public static function fromRequest(array $data): self
    {
        $self = new self();

        $self->s = $data['s'] ?? null;
        $self->with = $data['with'] ?? [];
        $self->isFeatured = $data['is_featured'] ?? null;
        $self->count = $data['count'] ?? null;
        $self->perPage = $data['per_page'] ?? null;
        $self->page = $data['page'] ?? null;
        $self->responseKeyAs = $data['as'] ?? 'param';
        $customParam = $data['custom_params'] ?? [];
        //TODO: remove the multidimensional array call
        if (isset($customParam[0][0]['columns']) and !empty($customParam[0][0]['columns'])) {
            $self->columns = $customParam[0][0]['columns'];
            $self->columns = array_unique(array_merge(['id', 'author_id'], $self->columns));
        }elseif(isset($data['custom_params']) and !empty($data['custom_params'])){
            $self->columns = $data['custom_params'];
            $self->columns = array_unique(array_merge(['id', 'author_id'], $self->columns));
        }else{
            $self->columns = ['*'];
        }
        $self->byCategory = $data['filters']['by_category'] ?? null;
        $self->type = $data['filters']['type'] ?? null;
        $self->status = $data['filters']['status'] ?? null;
        $self->orderBy = $data['filters']['order-by'] ?? null;
        $self->dir = $data['filters']['dir'] ?? null;

        return $self;
    }

    public function getS(): ?string
    {
        return $this->s;
    }

    public function setS(string $s): void
    {
        $this->s = $s;
    }

    public function getWith(): ?array
    {
        return $this->with;
    }

    public function setWith(array $with): void
    {
        $this->with = $with;
    }

    public function getByCategory(): ?int
    {
        return $this->byCategory;
    }

    public function setByCategory(int $byCategory): void
    {
        $this->byCategory = $byCategory;
    }

    public function getIsFeatured(): ?bool
    {
        return $this->isFeatured;
    }

    public function setIsFeatured(bool $isFeatured): void
    {
        $this->isFeatured = $isFeatured;
    }

    public function getType(): array|string|null
    {
        return $this->type;
    }

    public function setType(array|string $type): void
    {
        $this->type = $type;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getColumns(): array
    {
        return $this->columns;
    }

    public function setColumns(array $columns): void
    {
        $this->columns = $columns;
    }

    public function getCount(): ?int
    {
        return $this->count;
    }

    public function setCount(int $count): void
    {
        $this->count = $count;
    }

    public function getPerPage(): ?int
    {
        return $this->perPage;
    }

    public function setPerPage(int $perPage): void
    {
        $this->perPage = $perPage;
    }

    public function getPage(): ?int
    {
        return $this->page;
    }

    public function setPage(?int $page): void
    {
        $this->page = $page;
    }

    public function getOrderBy(): ?string
    {
        return $this->orderBy;
    }

    public function setOrderBy(string $orderBy): void
    {
        $this->orderBy = $orderBy;
    }

    public function getDir(): ?string
    {
        return $this->dir;
    }

    public function setDir(?string $dir): void
    {
        $this->dir = $dir;
    }

    public function getResponseKeyAs(): ?string
    {
        return $this->responseKeyAs;
    }

    public function setResponseKeyAs(string $responseKeyAs): void
    {
        $this->responseKeyAs = $responseKeyAs;
    }
}
