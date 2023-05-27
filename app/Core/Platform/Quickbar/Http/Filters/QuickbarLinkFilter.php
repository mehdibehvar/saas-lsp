<?php

namespace App\Core\Platform\Quickbar\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use Illuminate\Database\Eloquent\Builder;

class QuickbarLinkFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = QuickbarLink::query()->with('icon');
    }

    public function search(?string $searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('title', 'LIKE', "%$searchKey%")
                ->orWhere('url', 'LIKE', "%$searchKey%")
                ->orWhereHas('icon', function (Builder $query) use ($searchKey) {
                    $query->orWhere('class', 'LIKE', "%$searchKey%")
                        ->orWhere('keywords', 'LIKE', "%$searchKey%")
                        ->orWhere('code', 'LIKE', "%$searchKey%");
                });

        });

        return $this;
    }
}
