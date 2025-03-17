<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class SuccessProbabilityFilter implements SearchHandler
{
    public function query(Builder $query, $param): Builder
    {
        return $query->where('current_success_probability', '=', $param);
    }
}
