<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Http\Filters\ProductsFilter;

class ProductGlobalSearchService
{
    public function search(string $searchKey, int $topicPerPage, string $pageName, int $page)
    {
        return (new ProductsFilter)
            ->withCount(['items' => fn($query) => $query->whereNotNull('published_at')])
            ->search($searchKey)
            ->onSale()
            ->orderByDesc('created_at')
            ->paginate(
                $topicPerPage,
                ['slug', 'title', 'price', 'meta'],
                $pageName,
                $page
            );
    }
}
