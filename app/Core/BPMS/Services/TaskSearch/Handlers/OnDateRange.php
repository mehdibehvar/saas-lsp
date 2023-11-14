<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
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
        return $query
            ->where(function (Builder $query) use ($param) {
                $query->onDateRange($param);
            });
    }
}
