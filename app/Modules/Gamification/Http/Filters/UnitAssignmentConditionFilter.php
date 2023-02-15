<?php

namespace App\Modules\Gamification\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Gamification\Entities\UnitAssignmentCondition;
use Illuminate\Database\Eloquent\Builder;

class UnitAssignmentConditionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = UnitAssignmentCondition::query()
            ->with(['event']);
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('event', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
