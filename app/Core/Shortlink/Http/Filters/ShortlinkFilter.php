<?php

namespace App\Core\Shortlink\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Shortlink\Entities\Shortlink;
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
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('url', 'LIKE', "%$searchKey%")
                ->orWhere('short_url', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
