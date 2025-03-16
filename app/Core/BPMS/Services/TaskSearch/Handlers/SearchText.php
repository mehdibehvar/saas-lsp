<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class SearchText implements SearchHandler
{
    public function query(Builder $query, $param): Builder
    {
        $taskTable = (new Task())->getTable();

        return $query
            ->where(function ($query) use ($param, $taskTable) {
                $query->where(fn($query) => $query
                    ->where("{$taskTable}.id", '=', $param)
                    ->orWhere('user_id', '=', $param)
                    ->orWhere('email', 'LIKE', "%$param%")
                    ->orWhere('mobile', 'LIKE', "%$param%")
                    ->orWhere('full_name', 'LIKE', "%$param%")
                    ->orWhere('description', 'LIKE', "%$param%")
                );
            });
    }
}
