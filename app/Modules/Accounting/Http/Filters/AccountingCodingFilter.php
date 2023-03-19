<?php

namespace App\Modules\Accounting\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Accounting\Entities\AccountingCoding;
use Illuminate\Database\Eloquent\Builder;

class AccountingCodingFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = AccountingCoding::query();
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->whereHas('user', function (Builder $query) use ($searchKey) {
                    $query->orWhere('mobile', 'like', "%$searchKey%")
                        ->orWhere('email', 'like', "%$searchKey%")
                        ->orWhere('display_name', 'like', "%$searchKey%")
                        ->orWhere('real_name', 'like', "%$searchKey%")
                        ->orWhere('slug', 'like', "%$searchKey%");
                });
        });

        return $this;
    }

    public function group($group)
    {
        $this->query->when($group, function (Builder $query) use ($group) {
            $query->where('account_group', '=', $group);
        });

        return $this;
    }
}
