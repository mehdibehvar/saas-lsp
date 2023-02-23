<?php

namespace App\Core\EntityCustomType\Http\Filters;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class EntityCustomTypeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = EntityCustomType::query();
    }

    public function search($searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function type($entity): static
    {
        $this->query->when($entity, function (Builder $query) use ($entity) {
            $map = config('entityCustomType.model_map', []);
            $query->where('entity', '=', $map[$entity]);
        });

        return $this;
    }
}
