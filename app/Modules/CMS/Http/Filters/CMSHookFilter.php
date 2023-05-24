<?php

namespace App\Modules\CMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\CMS\Entities\CMSHooks;
use Illuminate\Database\Eloquent\Builder;

class CMSHookFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = CMSHooks::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->orWhere('title_en', 'LIKE', "%$searchKey%")
                ->orWhere('title_fa', 'LIKE', "%$searchKey%")
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('description', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function latest(): static
    {
        $this->query->latest();
        return $this;
    }
}
