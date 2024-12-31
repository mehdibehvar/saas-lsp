<?php

namespace App\Core\Notify\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Notify\Entities\EventNotifyConfig;
use Illuminate\Database\Eloquent\Builder;

class EventNotifyConfigFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = EventNotifyConfig::query();
    }

    public function search(string $searchKey = null): static
    {
        if (empty($searchKey)) {
            return $this;
        }

        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhereHas('notification', function (Builder $query) use ($searchKey) {
                    $query->where('title', 'LIKE', "%$searchKey%");
                });
        });

        return $this;
    }
}
