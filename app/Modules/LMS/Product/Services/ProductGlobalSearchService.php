<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\General\Contracts\GloballySearch;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;

class ProductGlobalSearchService extends GloballySearch
{
    public function search(string $searchKey)
    {
        $columns = ['slug', 'title', 'price', 'meta'];

        return (new ProductsFilter)
            ->withCount(['items' => fn($query) => $query->whereNotNull('published_at')])
            ->search($searchKey)
            ->onSale()
            ->orderByDesc('created_at')
            ->paginate($this->perPage(), $columns, $this->pageName(), $this->page())
            ->onEachSide(1);
    }
}
