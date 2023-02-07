<?php

namespace Modules\LMS\Http\Filters;

use Core\Contracts\EntityFilter;
use Illuminate\Http\Request;
use Modules\LMS\Entities\Product\Product;

class ProductsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Product::query();
    }

    public function search(?string $keyword): self
    {
        if (!$keyword) {
            return $this;
        }

        $this->query->where('title', 'like', "%$keyword%");

        return $this;
    }

    public function applyRequestFilters(Request $request): self
    {
        $filters = ['teacher_id' => ['=', 'teacher_id'], 'category' => ['=', 'category_id'], 'price_min' => ['>=', 'price'], 'price_max' => ['<=', 'price'], 'status' => ['=', 'status']];

        foreach ($filters as $query_param => [$operator, $product_field]) {
            if ($request->query->has($query_param)) {
                $this->query->where($product_field, $operator, $request->query->get($query_param));
            }
        }

        return $this;
    }

    public function orderBy(string $column, string $value): self
    {
        $this->query->orderBy($column, $value);

        return $this;
    }
}
