<?php

namespace App\Core\BI\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\BI\Entities\Dashboard;
use Illuminate\Database\Eloquent\Builder;

class DashboardFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Dashboard::query();
    }

    public function search(?string $searchKey = null): static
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
}
