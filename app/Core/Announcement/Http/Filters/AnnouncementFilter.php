<?php

namespace App\Core\Announcement\Http\Filters;

use App\Core\Announcement\Entities\Announcement;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class AnnouncementFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Announcement::query()
            ->with('entity');
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where(function (Builder $query) use ($searchKey) {
                $query->where('id', '=', $searchKey)
                    ->orWhere('title', 'LIKE', "%$searchKey%")
                    ->orWhere('content', 'LIKE', "%$searchKey%");
            });
        });

        return $this;
    }
}
