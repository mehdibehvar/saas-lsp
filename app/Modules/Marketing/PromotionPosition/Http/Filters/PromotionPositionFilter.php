<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Filters;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\SuperType\Entities\SuperType;
use App\Core\General\Contracts\EntityFilter;
use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use Illuminate\Database\Eloquent\Builder;

class PromotionPositionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = PromotionPosition::query();
    }

    public function search($searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

}
