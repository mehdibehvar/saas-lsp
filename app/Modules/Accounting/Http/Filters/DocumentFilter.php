<?php

namespace App\Modules\Accounting\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Accounting\Entities\AccountingDocument;
use Illuminate\Database\Eloquent\Builder;

class DocumentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = AccountingDocument::query()->with(['records', 'records.account', 'creator', 'payment', 'user']);
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('doc_id', '=', $searchKey)
                ->orWhereHas('user', function (Builder $query) use ($searchKey) {
                    $query->search($searchKey);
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
}
