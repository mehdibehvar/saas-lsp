<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class OnlyCurrentOwnerTasks implements SearchHandler
{
    /**
     * @param Builder $query
     * @param User $param
     * @return Builder
     */
    public function query(Builder $query, $param): Builder
    {
        return $query->where('owner_id', '=', $param->id);
    }
}
