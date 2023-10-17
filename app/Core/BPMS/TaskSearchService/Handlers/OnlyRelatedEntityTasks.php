<?php

namespace App\Core\BPMS\TaskSearchService\Handlers;

use App\Core\BPMS\TaskSearchService\Contracts\SearchHandler;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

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
