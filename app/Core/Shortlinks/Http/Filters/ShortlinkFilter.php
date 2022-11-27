<?php

namespace Core\Persona\Http\Filters;

use Core\Contracts\EntityFilter;
use Core\Shortlinks\Entities\Shortlink;
use Illuminate\Database\Eloquent\Builder;

class ShortlinkFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Shortlink::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('name', 'LIKE', "%$searchKey%")
                ->orWhere('description', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
