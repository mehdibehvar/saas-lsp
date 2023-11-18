<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class OnlyFailureReasonTasks implements SearchHandler
{
    /**
     * @param Builder $query
     * @param int $param
     * @return Builder
     */
    public function query(Builder $query, $param): Builder
    {
        return $query->where('failure_reason_id', '=', $param);
    }
}
