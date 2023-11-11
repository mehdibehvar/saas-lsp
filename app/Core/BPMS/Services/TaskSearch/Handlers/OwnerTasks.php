<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class OwnerTasks implements SearchHandler
{
    /**
     * @param Builder $query
     * @param int $param owner id
     * @return Builder
     */
    public function query(Builder $query, $param): Builder
    {
        return $query->where('owner_id', '=', $param);
    }
}
