<?php

namespace App\Modules\Accounting\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Accounting\Entities\AccountingRecord;
use Illuminate\Database\Eloquent\Builder;

class AccountingRecordFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = AccountingRecord::query();
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->whereHas('form', function (Builder $query) use ($searchKey) {
                    $query->orWhere('mobile', 'like', "%$searchKey%")
                        ->orWhere('email', 'like', "%$searchKey%")
                        ->orWhere('display_name', 'like', "%$searchKey%")
                        ->orWhere('real_name', 'like', "%$searchKey%")
                        ->orWhere('slug', 'like', "%$searchKey%");
                })
                ->whereHas('to', function (Builder $query) use ($searchKey) {
                    $query->orWhere('mobile', 'like', "%$searchKey%")
                        ->orWhere('email', 'like', "%$searchKey%")
                        ->orWhere('display_name', 'like', "%$searchKey%")
                        ->orWhere('real_name', 'like', "%$searchKey%")
                        ->orWhere('slug', 'like', "%$searchKey%");
                });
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

    public function status($status): self
    {
        $this->query->when($status, function (Builder $query) use ($status) {
            $query->where('status', '=', $status);
        });

        return $this;
    }
}
