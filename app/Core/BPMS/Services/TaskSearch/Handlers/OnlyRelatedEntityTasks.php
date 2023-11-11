<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class OnlyRelatedEntityTasks implements SearchHandler
{
    /**
     * @param Builder $query
     * @param object $param
     * @return Builder
     */
    public function query(Builder $query, $param): Builder
    {
        return $query->where('entity_type', '=', $param->tableName)
            ->where('entity_id', '=', $param->id);
    }
}
