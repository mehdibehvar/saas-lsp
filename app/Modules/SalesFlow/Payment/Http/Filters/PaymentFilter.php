<?php

namespace App\Modules\SalesFlow\Payment\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Database\Eloquent\Builder;

class PaymentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Payment::query()
            ->has('cart')
            ->with([
                       'cart', 'cart.items', 'cart.items.entity',
                       'cart.items.coupon', 'cart.coupon',
                       'cart.user', 'gateway', 'documents', 'documents.records',
                   ]);
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query
                ->where(function (Builder $query) use ($searchKey) {
                    $query
                        ->orWhere('id', '=', $searchKey)
                        ->orWhere('transaction_id', '=', $searchKey)
                        ->orWhere('ref_id', '=', $searchKey)
                        ->orWhere('ip', 'LIKE', "%$searchKey%");
                })
                ->orWhereHas('cart', function (Builder $query) use ($searchKey) {
                    $query->whereHas('user', function (Builder $query) use ($searchKey) {
                        $query->search($searchKey);
                    });
                });
        });

        return $this;
    }
}
