<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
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
