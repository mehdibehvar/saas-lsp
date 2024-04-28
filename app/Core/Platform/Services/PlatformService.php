<?php

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Platform;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class PlatformService
{
    private static $instance = null;
    private $defaultEnables  = [
        'core',
        'platform',
    ];
    protected $platforms;

    private function __construct()
    {
        $this->loadPlatforms();
    }

    private function __clone()
    {
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    protected function loadPlatforms(): void
    {
        $this->platforms = Cache::rememberForever('platform_modules', function () {
            Artisan::call('module:persist-to-table');
            return Platform::select(['id', 'slug', 'name_en', 'name_fa', 'type', 'is_active', 'is_expanded'])->get();
        });

        foreach ($this->platforms as $key => $value) {
            if (in_array($value->slug, $this->defaultEnables)) {
                $this->platforms[$key]->is_active = 1;
            }
        }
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
            if (in_array($platform->slug, $this->defaultEnables)) {
                return true;
            }
            
            return $platform->is_active && $platform->type->value === 'module';
        });
    }
}
