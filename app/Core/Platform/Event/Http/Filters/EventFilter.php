<?php

namespace App\Core\Platform\Event\Http\Filters;

use App\Core\Platform\Event\Entities\Event;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class EventFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Event::query();
    }

    public function search(?string $searchKey): self
    {
        $this->query
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->orWhere('name_en', 'like', "%$searchKey%")
                    ->orWhere('name_fa', 'like', "%$searchKey%")
                    ->orWhere('module', 'like', "%$searchKey%");
            });

        return $this;
    }
}
