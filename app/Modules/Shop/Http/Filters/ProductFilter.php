<?php

namespace App\Modules\Shop\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Shop\Entities\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Product::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('title_fa', 'LIKE', "%$searchKey%")
                ->orWhere('title_en', 'LIKE', "%$searchKey%")
                ->orWhere('short_description', 'LIKE', "%$searchKey%")
                ->orWhere('long_description', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byStatus(?string $entity): static
    {
        if (!empty($entity)) {
            $this->query->where('status', $entity);
        }
        return $this;
    }

    public function byAttributes(Request $request): static
    {
        if ($request->filled('attr')) {
            foreach ($request->get('attr') as $attribute) {
                $this->query->whereHas('attributes', function (Builder $query) use ($attribute) {
                    return $query->where('attribute_id', $attribute['attribute_id']);
                });
                if (is_array($attribute['value_id'])) {
                    $this->query->whereHas('attributes', function ($query) use ($attribute) {
                        return $query->whereIn('value_id', $attribute['value_id']);
                    });
                } else {
                    $this->query->whereHas('attributes', function ($query) use ($attribute) {
                        return $query->where('value_id', $attribute['value_id']);
                    });
                }
            }
        }
        return $this;
    }

    public function byPrices(Request $request): static
    {
        if ($request->anyFilled('min_price', 'max_price')) {
            $minPrice = $request->get('min_price');
            $maxPrice = $request->get('max_price');


            if ($request->filled('min_price')) {
                $this->query->whereHas('variants', function ($query) use ($minPrice) {
                    return $query->where('inventory', '>', 0)->where('price_percent', '>=', $minPrice);
                });
            }

            if ($request->filled('max_price')) {
                $this->query->whereHas('variants', function ($query) use ($maxPrice) {
                    return $query->where('inventory', '>', 0)->where('price_percent', '<=', $maxPrice);
                });
            }
        }
        return $this;
    }

    public function bySort($request):static
    {
        if ($request->has('sort_by')) {
            switch ($request->get('sort_by')) {
                case 'newest':
                    $this->query->orderBy('created_at', 'desc');
                    break;
                case 'expensive':
                    $this->query->join('shop_product_variants', 'shop_products.id', '=', 'shop_product_variants.product_id')
                        ->select('shop_products.*')
                        ->selectRaw('MAX(shop_product_variants.price_percent) as max_price')
                        ->groupBy('shop_products.id')
                        ->orderBy('max_price', 'desc');
                    break;
                case 'inexpensive':
                    $this->query->join('shop_product_variants', 'shop_products.id', '=', 'shop_product_variants.product_id')
                        ->select('shop_products.*')
                        ->selectRaw('MIN(shop_product_variants.price_percent) as min_price')
                        ->groupBy('shop_products.id')
                        ->orderBy('min_price', 'asc');
                    break;
            }
        }
        return $this;
    }
}
