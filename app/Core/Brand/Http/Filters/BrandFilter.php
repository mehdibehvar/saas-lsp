<?php

namespace App\Core\Brand\Http\Filters;

use App\Core\Brand\Entities\Brand;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class BrandFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Brand::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
