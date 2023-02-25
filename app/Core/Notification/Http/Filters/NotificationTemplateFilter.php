<?php

namespace App\Core\Notification\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Notification\Entities\NotificationTemplate;
use Illuminate\Database\Eloquent\Builder;

class NotificationTemplateFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = NotificationTemplate::query()->with('event');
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
