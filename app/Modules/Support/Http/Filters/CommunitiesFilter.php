<?php

namespace App\Modules\Support\Http\Filters;

use App\Modules\Support\Entities\Community;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class CommunitiesFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Community::query()
            ->whereNull('parent_id')
            ->withCount('topics')
            ->with('children');
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('description', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
