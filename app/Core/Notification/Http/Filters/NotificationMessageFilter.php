<?php

namespace App\Core\Notification\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Notification\Entities\NotificationMessage;
use Illuminate\Database\Eloquent\Builder;

class NotificationMessageFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = NotificationMessage::query()
            ->with('event')
            ->where('entity_type', '=', null);
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('title', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
