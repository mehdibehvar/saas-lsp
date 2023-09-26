<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
use Illuminate\Http\Request;

class ProductParamService
{
    private array $acceptedRequestData = [
        'with',
        's',
        'categories',
        'order-by',
        'dir',
        'per_page',
        'page',
    ];

    private array $acceptedParams = [
        'super_type',
    ];

    public function __construct(private Request $request)
    {
    }

    public function result(): array
    {
        $products = (new ProductsFilter())
            ->with($this->with())
            ->search($this->searchKey())
            ->onSale()
            ->queryParams($this->queryParams())
            ->terms($this->terms())
            ->filter(['persona' => $this->persona(), 'product_type' => $this->productType()]);

        if ($this->hasOrderBy()) {
            $products = $products->orderBy($this->orderBy(), $this->dir());
        }

        $products = $products->cloneQuery()
            ->paginate($this->perPage(), ['*'], 'page', $this->page());

        ProductsResource::collection($products);

        return $products?->toArray() ?? [];
    }

    private function with(): array
    {
        return $this->request->get('with') ?? [];
    }

    private function searchKey(): ?string
    {
        return $this->request->get('s');
    }

    private function queryParams(): array
    {
        return $this->request->only($this->acceptedParams) ?? [];
    }

    private function terms(): array
    {
        return $this->request->get('categories') ?? [];
    }

    private function persona()
    {
        return $this->request->get('persona');
    }

    private function productType()
    {
        return $this->request->get('product_type');
    }

    private function hasOrderBy(): bool
    {
        return $this->request->has('order-by');
    }

    private function orderBy(): string
    {
        return $this->request->get('order-by');
    }

    private function dir(): string
    {
        return $this->request->get('dir') ?? 'asc';
    }

    private function perPage(): int
    {
        return $this->request->get('per_page') ?? config('pagination.default_per_page');
    }

    private function page(): int
    {
        return $this->request->get('page') ?? 1;
    }
}
