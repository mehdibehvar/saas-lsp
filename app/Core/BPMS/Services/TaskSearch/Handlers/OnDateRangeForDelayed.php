<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class OnDateRangeForDelayed implements SearchHandler
{
    /**
     * @param Builder $query
     * @param DateRange $param
     * @return Builder
     */
    public function query(Builder $query, $param): Builder
    {
        return $query
            ->whereHas('state', function (Builder $query) {
                $query->whereNotIn('position', [
                    StatePosition::FinalFailed, StatePosition::FinalSuccess, StatePosition::FinalClosed,
                ]);
            })
            ->onDateRange($param);
    }
}
