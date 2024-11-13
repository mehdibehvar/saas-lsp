<?php

namespace App\Services\Cache;

use Illuminate\Database\Eloquent\Model;

interface CacheHandler
{
    public function relationId(Model $relatedModel): ?int;
}