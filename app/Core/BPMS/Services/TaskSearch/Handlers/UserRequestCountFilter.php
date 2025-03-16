<?php

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class UserRequestCountFilter implements SearchHandler
{
    public function query(Builder $query, $param): Builder
    {
        $operator = $param === -1 ? '>' : '=';
        $count = $param === -1 ? 3 : $param;

        return $query->whereHas(
            'followups',
            fn (Builder $query) => $query
                ->where('type', '=', FollowupType::Request),
            $operator,
            $count
        );
    }
}
