<?php

namespace App\Core\Platform\Icon\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Platform\Icon\Entities\Icon;
use Illuminate\Database\Eloquent\Builder;

class IconFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Icon::query();
    }

    public function search(?string $searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('class', 'LIKE', "%$searchKey%")
                ->orWhere('keywords', 'LIKE', "%$searchKey%")
                ->orWhere('code', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
