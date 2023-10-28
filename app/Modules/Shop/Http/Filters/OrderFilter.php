<?php

namespace App\Modules\Shop\Http\Filters;

use App\Core\Attribute\Entities\Attribute;
use App\Core\General\Contracts\EntityFilter;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Entities\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class OrderFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Order::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('id', 'LIKE', "%$searchKey%")
                ->orWhere('code', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byPaymentStatus(Request $request): static
    {
        if ($request->filled('payment_status')) {
            $this->query->where('payment_status', $request->get('payment_status'));
        }
        return $this;
    }
}
