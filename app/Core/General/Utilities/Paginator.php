<?php

namespace App\Core\General\Utilities;

use Illuminate\Pagination\LengthAwarePaginator;

class Paginator
{
    public static function paginate($collection, $perPage)
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $pagedData = $collection->slice(($currentPage - 1) * $perPage)->take($perPage);

        return new LengthAwarePaginator(
            $pagedData,
            $collection->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
    }
}
