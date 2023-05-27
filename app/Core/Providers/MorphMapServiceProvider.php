<?php

namespace App\Core\Providers;

use App\Core\General\Services\EntityMap\Facades\EntityMap;
use Illuminate\Support\ServiceProvider;

class MorphMapServiceProvider extends ServiceProvider
{
    public function boot()
    {
        EntityMap::enforceMorphMap();
    }
}
