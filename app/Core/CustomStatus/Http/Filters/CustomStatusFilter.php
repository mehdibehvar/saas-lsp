<?php

namespace App\Core\CustomStatus\Http\Filters;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\SuperType\Entities\SuperType;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class CustomStatusFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = CustomStatus::query();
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
            $query->where('entity_type', '=', $entity);
        });

        return $this;
    }
}
