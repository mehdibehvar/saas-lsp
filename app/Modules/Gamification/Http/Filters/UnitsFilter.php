<?php

namespace Modules\Gamification\Http\Filters;

use Core\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use Modules\Gamification\Entities\GamificationUnit;
use Modules\Support\Entities\Topic;
use Modules\Support\Enums\TopicStatus;

class UnitsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = GamificationUnit::query();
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
            $query->where('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('payload', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
