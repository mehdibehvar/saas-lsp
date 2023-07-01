<?php

namespace App\Core\Platform\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Platform\Entities\Theme;
use Illuminate\Database\Eloquent\Builder;

class ThemeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Theme::query();
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('payload', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function mode($mode): static
    {
        $this->query->when($mode, function (Builder $query) use ($mode) {
            $query->where('mode', '=', $mode);
        });

        return $this;
    }
}
