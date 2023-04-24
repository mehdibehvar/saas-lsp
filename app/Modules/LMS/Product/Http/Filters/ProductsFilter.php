<?php

namespace App\Modules\LMS\Product\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Term\Entities\Term;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;

class ProductsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Product::query();
//        $this->query->with('items');
    }

    public function search(?string $keyword): self
    {
        if (!$keyword) {
            return $this;
        }

        $this->query
            ->orWhere('id', 'like', "%$keyword%")
            ->orWhere('slug', 'like', "%$keyword%")
            ->orWhere('title', 'like', "%$keyword%")
            ->orWhere('supertype', 'like', "%$keyword%")
            ->orWhere('stream_service', 'like', "%$keyword%")
            ->orWhere('price', 'like', "%$keyword%")
            ->orWhere('age_range', 'like', "%$keyword%");

        return $this;
    }

    public function applyRequestFilters(Request $request): self
    {
        $filters = ['category' => ['=', 'category_id'], 'price_min' => ['>=', 'price'], 'price_max' => ['<=', 'price'], 'status' => ['=', 'status']];

        foreach ($filters as $query_param => [$operator, $product_field]) {
            if ($request->query->has($query_param)) {
                $this->query->where($product_field, $operator, $request->query->get($query_param));
            }
        }

        return $this;
    }

    public function superType(?string $supertype = null): self
    {
        if (is_null($supertype) or empty($supertype)) {
            return $this;
        }

        $this->query->where('supertype', 'like', "%$supertype%");

        return $this;
    }

    public function terms(?array $terms = []): self
    {
        if (empty($terms) or is_null($terms)) {
            return $this;
        }

        $this->query->join('termmables', 'termmables.entity_id', '=', 'lms_products.id')
            ->where('termmables.entity_type', '=', 'App\Modules\LMS\Product\Entities\Product')
            ->where('term_type', '=', 'category')
            ->whereIn('termmables.term_id', $terms);

        /*$this->query->join('core_terms', 'core_terms.module', '=', 'lms')
            ->select('*')
            ->whereIn('core_terms.id', $terms);*/

        return $this;
    }
}
