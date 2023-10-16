<?php

namespace App\Core\BPMS\TaskSearchService\Handlers;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\TaskSearchService\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class OnlyWorkflowTypeTasks implements SearchHandler
{
    /**
     * @param Builder $query
     * @param WorkflowType $param
     * @return Builder
     */
    public function query(Builder $query, $param): Builder
    {
        return $query->whereHas('workflow', function (Builder $query) use ($param) {
            $query->where('type', '=', $param);
        });
    }
}
