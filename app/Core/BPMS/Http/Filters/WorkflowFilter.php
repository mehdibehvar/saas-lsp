<?php

namespace App\Core\BPMS\Http\Filters;

use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class WorkflowFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Workflow::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
