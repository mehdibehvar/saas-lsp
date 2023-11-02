<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
use Illuminate\Http\Request;

class ProductParamService
{
    private array $with;
    private ?string $searchKey;
    private array $categories;
    private $persona;
    private ?int $productType;
    private ?string $orderBy;
    private string $dir;
    private int $perPage;
    private int $page;

    private array $acceptedParams = [
        'super_type',
    ];

    public function __construct(private Request $request)
    {
        $this->with = $this->request->get('with') ?? [];
        $this->searchKey = $this->request->get('s');
        $this->categories = $this->request->get('categories') ?? [];
        $this->persona = $this->request->get('persona');
        $this->productType = $this->request->get('product_type');
        $this->orderBy = $this->request->get('order-by');
        $this->dir = $this->request->get('dir') ?? 'asc';
        $this->perPage = $this->request->get('per_page') ?? config('pagination.default_per_page');
        $this->page = $this->request->get('page') ?? 1;
    }

    public function result(): array
    {
        $products = (new ProductsFilter())
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                },
                'enrollments'
            ])
            ->with(array_merge(['terms'], $this->with()))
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

        $products->each(function ($product){
            $product->main_teacher = $product->mainTeacher();
        });

        ProductsResource::collection($products);

        return $products?->toArray() ?? [];
    }

    private function queryParams(): array
    {
        return $this->request->only($this->acceptedParams) ?? [];
    }

    private function with(): array
    {
        return $this->with;
    }

    private function searchKey(): ?string
    {
        return $this->searchKey;
    }

    private function terms(): array
    {
        return $this->categories;
    }

    private function persona()
    {
        return $this->persona;
    }

    private function productType(): ?int
    {
        return $this->productType;
    }

    private function hasOrderBy(): bool
    {
        return $this->request->has('order-by');
    }

    private function orderBy(): string
    {
        return $this->orderBy;
    }

    private function dir(): string
    {
        return $this->dir;
    }

    private function perPage(): int
    {
        return $this->perPage;
    }

    private function page(): int
    {
        return $this->page;
    }
}
