<?php

namespace App\Modules\SalesFlow\Payment\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use Illuminate\Database\Eloquent\Builder;

class GatewayFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Gateway::query();
    }

    public function search($searchKey): self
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
