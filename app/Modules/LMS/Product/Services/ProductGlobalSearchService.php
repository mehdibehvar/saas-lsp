<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\General\Contracts\GloballySearch;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;

class ProductGlobalSearchService extends GloballySearch
{
    public function search(string $searchKey)
    {
        $columns = ['slug', 'title', 'price', 'meta'];

        return (new ProductsFilter)
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                },
            ])
            ->with([
                'userFaculty' => fn ($query) => $query->wherePivot('is_main', true)
                    ->wherePivot('type', FacultyType::Teacher)
                    ->with('employee.position', 'resume')
            ])
            ->search($searchKey)
            ->onSale()
            ->orderByDesc('created_at')
            ->paginate($this->perPage(), $columns, $this->pageName(), $this->page())
            ->onEachSide(1);
    }
}
