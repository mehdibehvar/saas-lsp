<?php

namespace App\Modules\Gamification\Unit\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Gamification\Unit\Entities\Unit;

class UnitsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Unit::query();
    }

    public function type($type): self
    {
        $this->query
            ->when($type, function (Builder $query) use ($type) {
                $query->where('type', $type);
            });

        return $this;
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', 'LIKE', $searchKey)
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('payload', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
