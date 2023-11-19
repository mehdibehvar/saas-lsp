<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;
use Illuminate\Http\Request;

class ProductParamDTO implements RichCollectorDTOs
{
    private array $categories;
    private int $perPage;
    private string $as;
    private array $with;
    private ?string $searchKey;
    private $persona;
    private ?int $productType;
    private ?string $orderBy;
    private string $dir;
    private int $page;
    private ?string $superType;

    public static function arguments(array $data): self
    {
        $request = Request::capture();
        $self = new self();
        $self->categories = $data['categories'] ?? $request->get('categories', []);
        $self->perPage = $data['per_page'] ?? $request->get('page', config('pagination.default_per_page'));
        $self->as = $data['as'] ?? 'param';
        $self->with = $data['with'] ?? $request->get('with', []);
        $self->searchKey = $data['s'] ?? $request->get('s');
        $self->persona = $data['persona'] ?? $request->get('persona');
        $self->productType = $data['product_type'] ?? $request->get('product_type');
        $self->orderBy = $data['order-by'] ?? $request->get('order-by');
        $self->dir = $data['dir'] ?? $request->get('dir', 'asc');
        $self->page = $data['page'] ?? $request->get('page', 1);
        $self->superType = $data['super_type'] ?? $request->get('super_type');

        return $self;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function setCategories(array $categories): void
    {
        $this->categories = $categories;
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function setPerPage(int $perPage): void
    {
        $this->perPage = $perPage;
    }

    public function getAs(): string
    {
        return $this->as;
    }

    public function setAs(string $as): void
    {
        $this->as = $as;
    }

    public function getWith(): array
    {
        return $this->with;
    }

    public function setWith(array $with): void
    {
        $this->with = $with;
    }

    public function getSearchKey(): ?string
    {
        return $this->searchKey;
    }

    public function setSearchKey(?string $searchKey): void
    {
        $this->searchKey = $searchKey;
    }

    public function getPersona()
    {
        return $this->persona;
    }

    public function setPersona($persona): void
    {
        $this->persona = $persona;
    }

    public function getProductType(): ?int
    {
        return $this->productType;
    }

    public function setProductType(int $productType): void
    {
        $this->productType = $productType;
    }

    public function getOrderBy(): ?string
    {
        return $this->orderBy;
    }

    public function hasOrderBy(): bool
    {
        return !is_null($this->getOrderBy());
    }

    public function setOrderBy(string $orderBy): void
    {
        $this->orderBy = $orderBy;
    }

    public function getDir(): string
    {
        return $this->dir;
    }

    public function setDir(string $dir): void
    {
        $this->dir = $dir;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    public function getSuperType(): ?string
    {
        return $this->superType;
    }

    public function setSuperType(string $superType): void
    {
        $this->superType = $superType;
    }
}
