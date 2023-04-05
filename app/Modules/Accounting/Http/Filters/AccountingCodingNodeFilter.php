<?php

namespace App\Modules\Accounting\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Accounting\Entities\AccountingRecord;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Accounting\Entities\AccountingCodingNode;

class AccountingCodingNodeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = AccountingCodingNode::query();
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('title', '=', "%$searchKey%")
                ->orWhere('code', '=', "%$searchKey%");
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

    public function bedOrBes($bedOrBes): self
    {
        $this->query->when($bedOrBes, function (Builder $query) use ($bedOrBes) {
            $query->where('bed_or_bes', '=', $bedOrBes);
        });

        return $this;
    }
}
