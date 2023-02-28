<?php

namespace App\Modules\Organization\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Organization\Entities\Organization;
use Illuminate\Database\Eloquent\Builder;

class OrganizationFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Organization::query()->with(['owner']);
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function parent($parent): static
    {
        $this->query->where('parent_id', '=', $parent);

        return $this;
    }
}
