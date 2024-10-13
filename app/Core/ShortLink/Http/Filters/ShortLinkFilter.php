<?php

namespace App\Core\ShortLink\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\ShortLink\Entities\ShortLink;
use Illuminate\Database\Eloquent\Builder;

class ShortLinkFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = ShortLink::query();
    }

    public function search(string $searchKey = null): static
    {
        if (!$searchKey) {
            return $this;
        }
        $searchKey = html_anti_xss($searchKey);
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('url', 'LIKE', "%$searchKey%")
                ->orWhere('title', 'LIKE', "%$searchKey%")
                ->orWhere('budget', 'LIKE', "%$searchKey%")
                ->orWhere('short_url', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function filterTab(): static
    {
        $tab = request()->get('tab');
        if (isset($tab)) {
            $this->query->where(static function (Builder $query) use ($tab): void {
                switch ($tab) {
                    case 'manually':
                        $query->whereNull(['entity_type', 'entity_id']);
                        break;
                    case 'automatic':
                        $query->whereNotNull(['entity_type', 'entity_id']);
                        break;
                }
            });
        }
        return $this;
    }

}
