<?php

namespace App\Core\Notify\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Notify\Entities\EventNotification;
use Illuminate\Database\Eloquent\Builder;

class EventNotificationFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = EventNotification::query();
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
