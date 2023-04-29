<?php

namespace App\Modules\Accounting\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Accounting\Entities\AccountingAccount;

class AccountFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = AccountingAccount::query()
            ->whereNull('parent_code')
            ->with(['children']);
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('code', '=', $searchKey)
                ->orWhere('title', '=', "%$searchKey%");
        });

        return $this;
    }

    public function type($type): self
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $query->where('type', '=', $type);
        });

        return $this;
    }

    public function bedOrBes($side): self
    {
        $this->query->when($side, function (Builder $query) use ($side) {
            $query->where('side', '=', $side);
        });

        return $this;
    }
}
