<?php

namespace App\Core\BPMS\TaskSearchService\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface SearchHandler
{
    public function query(Builder $query, $param): Builder;
}
