<?php

namespace App\Modules\Gamification\Gift\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use Illuminate\Database\Eloquent\Builder;

class GiftUnlockConditionFilter extends EntityFilter
{
    public function __construct(Gift $gift)
    {
        $this->query = GiftUnlockCondition::query()->with(['event'])
            ->where('gift_id', '=', $gift->getKey());
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('event', 'LIKE', "%$searchKey%")
                ->orWhere('title', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
