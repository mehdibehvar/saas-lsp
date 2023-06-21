<?php

namespace App\Modules\SalesFlow\Cart\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Database\Eloquent\Builder;

class CartFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Cart::query()
            ->with([
                       'items', 'items.coupon', 'items.entity',
                       'payments', 'payments.gateway',
                       'user', 'coupon',
                   ]);
    }

    public function search($searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhereHas('user', function (Builder $query) use ($searchKey) {
                    $query->where('mobile', 'like', "%$searchKey%")
                        ->orWhere('email', 'like', "%$searchKey%")
                        ->orWhere('display_name', 'like', "%$searchKey%")
                        ->orWhere('real_name', 'like', "%$searchKey%")
                        ->orWhere('slug', 'like', "%$searchKey%");
                });
        });

        return $this;
    }

    public function user($userId)
    {
        $this->query->when($userId, function (Builder $query) use ($userId) {
            $query->where('user_id', '=', $userId);
        });

        return $this;
    }

    public function status($status): static
    {
        $this->query->when($status, function (Builder $query) use ($status) {
            $query->where('status', '=', $status);
        });

        return $this;
    }
}
