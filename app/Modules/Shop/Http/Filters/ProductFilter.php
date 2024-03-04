<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Shop\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Term\Entities\Term;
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
        $this->query->search($searchKey);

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
                $this->query->whereHas('attributes', static function (Builder $query) use ($attribute) {
                    return $query->where('attribute_id', $attribute['attribute_id']);
                });
                if (\is_array($attribute['value_id'])) {
                    $this->query->whereHas('attributes', static function ($query) use ($attribute) {
                        return $query->whereIn('value_id', $attribute['value_id']);
                    });

                    continue;
                }
                $this->query->whereHas('attributes', static function ($query) use ($attribute) {
                    return $query->where('value_id', $attribute['value_id']);
                });
            }
        }

        return $this;
    }

    public function byCategory(Request $request): static
    {
        if ($request->filled('category')) {
            $categoryId        = (int) $request->get('category');
            $categoryParentIds = Term::select(['id'])->whereParentId($categoryId)->get()->pluck('id')->toArray();
            $this->query->whereIn('category_id', [
                $categoryId,
                ...$categoryParentIds,
            ]);
        }

        return $this;
    }

    public function byHasInventory(Request $request): static
    {
        if ($request->filled('has_inventory')) {
            $hasInventory = $request->get('has_inventory') ? '> 0' : '= 0';
            $this->query->whereHas('variants', static function ($q) use ($hasInventory): void {
                $q->select(\DB::raw('SUM(inventory) as sum_inventory'))
                    ->havingRaw('sum_inventory ' . $hasInventory)
                ;
            });
        }

        return $this;
    }

    public function byPrices(Request $request): static
    {
        if ($request->anyFilled('min_price', 'max_price')) {
            $minPrice = $request->get('min_price');
            $maxPrice = $request->get('max_price');

            if ($request->filled('min_price')) {
                $this->query->whereHas('variants', static function ($query) use ($minPrice) {
                    return $query->where('inventory', '>', 0)->where('price_percent', '>=', $minPrice);
                });
            }

            if ($request->filled('max_price')) {
                $this->query->whereHas('variants', static function ($query) use ($maxPrice) {
                    return $query->where('inventory', '>', 0)->where('price_percent', '<=', $maxPrice);
                });
            }
        }

        return $this;
    }

    public function bySort($request): static
    {
        $sortOptions = [
            'newest'      => fn () => $this->query->orderBy('created_at', 'desc'),
            'expensive'   => fn () => $this->sortByPrice('desc', 'MAX', 'max_price'),
            'inexpensive' => fn () => $this->sortByPrice('asc', 'MIN', 'min_price'),
        ];

        $sortBy = $request->get('sort_by');

        if ($request->has('sort_by') && isset($sortOptions[$sortBy])) {
            $sortOptions[$sortBy]();
        }

        return $this;
    }

    private function sortByPrice($order, $function, $alias): void
    {
        $this->query->join('shop_product_variants', 'shop_products.id', '=', 'shop_product_variants.product_id')
            ->select('shop_products.*')
            ->selectRaw("{$function}(shop_product_variants.price_percent) as {$alias}")
            ->groupBy('shop_products.id')
            ->orderBy($alias, $order)
        ;
    }
}
