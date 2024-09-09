<?php

namespace App\Modules\LMS\Product\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use function PHPUnit\Framework\exactly;

/**
 * @property Product|Builder $query
 */
class ProductsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Product::query();
    }

    public function search(?string $keyword): self
    {
        $this->query->search($keyword);

        return $this;
    }

    public function applyRequestFilters(Request $request): self
    {
        $filters = ['category' => ['=', 'category_id'], 'price_min' => ['>=', 'price'], 'price_max' => ['<=', 'price'], 'status' => ['=', 'status'], 'type' => ['=', 'type']];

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
            ->where('termmables.entity_type', 'lms_products')
            ->whereIn('term_id', $terms);

        return $this;
    }

    public function persona($value): self
    {
        if (empty($value) or is_null($value)) {
            return $this;
        }

        $this->query->whereJsonContains('persona_ids', $value);

        return $this;
    }

    public function productType($value): self
    {
        if (is_null($value) or empty($value)) {
            return $this;
        }

        $this->query->where('type', $value);

        return $this;
    }

    public function onSale(): self
    {
        $this->query->where('is_on_sale', true);

        return $this;
    }

    public function dontList(): self
    {
        $this->query->where('dont_list', false);

        return $this;
    }
}
