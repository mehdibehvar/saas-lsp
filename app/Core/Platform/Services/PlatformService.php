<?php

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Platform;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class PlatformService
{
    protected $platforms;

    public function __construct()
    {
        $this->loadPlatforms();
    }

    protected function loadPlatforms(): void
    {
        $this->platforms = Cache::rememberForever('platform_modules', function () {
            Artisan::call('module:persist-to-table');
            return Platform::select(['id', 'slug', 'name_en', 'name_fa', 'type', 'is_active', 'is_expanded'])->get();
        });
    }

    public function getPlatforms()
    {
        return $this->platforms;
    }

    public function getModules()
    {
        return $this->platforms->filter(function ($platform) {
            return $platform->type->value === 'module';
        });
    }

    public function getActiveModules()
    {
        return $this->platforms->filter(function ($platform) {
            return $platform->is_active && $platform->type->value === 'module';
        });
    }
}
