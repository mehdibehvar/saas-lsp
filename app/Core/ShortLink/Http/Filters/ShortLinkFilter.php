<?php

namespace App\Core\ShortLink\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\ShortLink\Entities\ShortLink;
use Illuminate\Database\Eloquent\Builder;

class ShortLinkFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = ShortLink::query();
    }

    public function search(string $searchKey = null): static
    {
        if (!$searchKey) {
            return $this;
        }

        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('alias', 'LIKE', "%$searchKey%")
                ->orWhere('url', 'LIKE', "%$searchKey%")
                ->orWhere('short_url', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
