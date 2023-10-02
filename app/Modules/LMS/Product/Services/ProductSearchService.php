<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use Illuminate\Http\Request;

class ProductSearchService
{
    private string $keyword;

    public function search(): array
    {
        if (!$this->keyword) {
            return [];
        }
        $products = (new ProductsFilter())
            ->search($this->keyword)
//            ->superType($request->get('supertype'))
//            ->onSale()
//            ->orderBy('created_at', 'desc')
            ->get();

        return $products->toArray();
    }

    public function setSearchKeyword(string $keyword): void
    {
        $this->keyword = $keyword;
    }
}
