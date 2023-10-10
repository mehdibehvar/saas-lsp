<?php

namespace App\Modules\Shop\Http\Filters;

use App\Core\Attribute\Entities\Attribute;
use App\Core\General\Contracts\EntityFilter;
use App\Modules\Shop\Entities\Product;
use Illuminate\Database\Eloquent\Builder;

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
        if (!empty($entity)){
            $this->query->where('status', $entity);
        }
        return $this;
    }
}
