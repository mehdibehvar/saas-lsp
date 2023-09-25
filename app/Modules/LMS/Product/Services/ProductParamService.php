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
        'terms',
        'product_type',
        'persona',
    ];

    public function __construct(private Request $request)
    {
    }

    public function result()
    {
        $products = (new ProductsFilter())
            ->with($this->with())
            ->search($this->searchKey())
            ->onSale()
            ->queryParams($this->queryParams())
            ->terms($this->terms())
            ->filter(['persona' => $this->persona(), 'product_type' => $this->productType()]);

        if ($this->hasOrderBy()) {
            $products = $products->orderBy($request->get('order-by'), $request->get('dir') ?? 'asc');
        }

        $products = $products->cloneQuery()
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'), ['*'], 'page', $request->get('page'));

        ProductsResource::collection($products);
    }

    private function with(): array
    {
        return $this->request->get('with') ?? [];
    }

    private function searchKey(): string
    {
        return $this->request->get('s') ?? '';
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
}
