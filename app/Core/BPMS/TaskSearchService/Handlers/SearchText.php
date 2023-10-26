<?php

namespace App\Core\BPMS\TaskSearchService\Handlers;

use App\Core\BPMS\TaskSearchService\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class SearchText implements SearchHandler
{
    public function query(Builder $query, $param): Builder
    {
        return $query
            ->where(function ($query) use ($param) {
                $query->where(fn($query) => $query->where('id', '=', $param)
                    ->orWhere('user_id', '=', $param)
                    ->orWhere('email', 'LIKE', "%$param%")
                    ->orWhere('mobile', 'LIKE', "%$param%")
                    ->orWhere('full_name', 'LIKE', "%$param%")
                    ->orWhereHas('owner', function (Builder $query) use ($param) {
                        $query->where('display_name', 'LIKE', "%$param%");
                    }));
            });
    }
}
