<?php

namespace App\Modules\SalesFlow\Cart\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Builder;

class CouponFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Coupon::query()
            ->with('creator');
    }

    public function search($searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('label', 'like', "%$searchKey%");
        });

        return $this;
    }

    public function type($type): static
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $query->where('type', '=', $type);
        });

        return $this;
    }
}
