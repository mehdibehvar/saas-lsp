<?php

namespace App\Core\General\Utilities;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;

class DBUtilities
{
    public static function isConnectionOk(): bool
    {
        try {
            Schema::hasTable('sample_table');
        } catch (QueryException $exception) {
            return false;
        }

        return true;
    }
}
