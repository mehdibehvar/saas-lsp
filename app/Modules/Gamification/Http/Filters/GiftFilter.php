<?php

namespace App\Modules\Gamification\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Gamification\Entities\GamificationGift;

class GiftFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = GamificationGift::query()
            ->with(['organization', 'creator']);
    }

    public function type($type): self
    {
        $this->query
            ->when($type, function (Builder $query) use ($type) {
                $query->where('gift_type', '=', $type);
            });

        return $this;
    }

    public function accessMode($accessMode): self
    {
        $this->query
            ->when($accessMode, function (Builder $query) use ($accessMode) {
                $query->where('access_mode', '=', $accessMode);
            });

        return $this;
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('title', 'LIKE', "%$searchKey%")
                ->orWhere('description', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
