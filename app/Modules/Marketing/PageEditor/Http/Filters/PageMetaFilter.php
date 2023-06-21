<?php

namespace App\Modules\Marketing\PageEditor\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;
use Illuminate\Database\Eloquent\Builder;

class PageMetaFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = PageMeta::query();
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('route', 'LIKE', "%$searchKey%")
                ->orWhere('entity_type', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
