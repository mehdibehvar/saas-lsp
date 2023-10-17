<?php

namespace App\Core\BPMS\TaskSearchService\Handlers;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\TaskSearchService\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class OnDateRange implements SearchHandler
{
    /**
     * @param Builder $query
     * @param DateRange $param
     * @return Builder
     */
    public function query(Builder $query, $param): Builder
    {
        return $query->whereBetween('next_followup_date', $param->toArray());
    }
}
