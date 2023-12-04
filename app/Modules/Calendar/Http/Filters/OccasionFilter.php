<?php

namespace App\Modules\Calendar\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Calendar\Entities\Occasion;
use Illuminate\Database\Eloquent\Builder;

class OccasionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Occasion::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('title', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byUserId(int $id): static
    {
        $this->query->where('user_id', $id);
        return $this;
    }
}
