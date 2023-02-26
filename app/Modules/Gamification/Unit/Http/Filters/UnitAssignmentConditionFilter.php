<?php

namespace App\Modules\Gamification\Unit\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use Illuminate\Database\Eloquent\Builder;

class UnitAssignmentConditionFilter extends EntityFilter
{
    public function __construct(Unit $unit)
    {
        $this->query = UnitAssignmentCondition::query()->with(['event'])
            ->where('unit_id', '=', $unit->getKey());
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('event', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
