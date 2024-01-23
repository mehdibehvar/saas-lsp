<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\DTOs\ProductParamDTO;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;

class ProductParamService
{
    public function __construct(private ProductParamDTO $productParamDTO)
    {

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
            ->with(array_merge([
                'terms',
                'userFaculty' => fn ($query) => $query->wherePivot('is_main', true)
                    ->wherePivot('type', FacultyType::Teacher)
                    ->with('employee.position', 'resume')
            ], $this->productParamDTO->getWith()))
            ->search($this->productParamDTO->getSearchKey())
            ->onSale()
            ->superType($this->productParamDTO->getSuperType())
            ->terms($this->productParamDTO->getCategories())
            ->filter(['persona' => $this->productParamDTO->getPersona(), 'product_type' => $this->productParamDTO->getProductType()]);

        if ($this->productParamDTO->hasOrderBy()) {
            $products = $products->orderBy($this->productParamDTO->getOrderBy(), $this->productParamDTO->getDir());
        }

        $products = $products->cloneQuery()
            ->paginate($this->productParamDTO->getPerPage(), ['*'], 'page', $this->productParamDTO->getPage());

        $products->each(function ($product) {
            $product->main_teacher = $product->userFaculty->first();
        });

        ProductsResource::collection($products);

        return $products?->toArray() ?? [];
    }
}
