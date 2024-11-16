<?php

namespace App\Services\Cache;

use Illuminate\Database\Eloquent\Model;

interface CacheHandler
{
    public function getHostModelID(Model $relatedModel): ?int;
}