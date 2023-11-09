<?php

namespace App\Modules\Marketing\Campaign\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use Illuminate\Database\Eloquent\Builder;

class CampaginFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Campaign::query();
    }

    public function search(string $searchKey = null): static
    {
        if (is_null($searchKey)) {
            return $this;
        }

        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('title', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
