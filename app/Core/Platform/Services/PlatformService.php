<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Platform\Services;

use App\Core\General\Utilities\DBUtilities;
use App\Core\Platform\Entities\Platform;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class PlatformService
{
    protected Collection $platforms;
    private static ?PlatformService $instance = null;
    private array $defaultEnables             = [
        'core',
        'platform',
    ];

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

    public function getPlatforms(): Collection
    {
        return $this->platforms;
    }

    public function getModules(): Collection|\Illuminate\Support\Collection
    {
        return $this->platforms->filter(static function ($platform) {
            return in_array($platform->type->value, ['module', 'sub_module']);
        });
    }

    public function getActiveModules(): Collection|\Illuminate\Support\Collection
    {
        return $this->platforms->filter(function ($platform) {
            if (\in_array($platform->slug, $this->defaultEnables, true)) {
                return true;
            }

            return $platform->is_active && in_array($platform->type->value, ['module', 'sub_module']);
        });
    }

    protected function loadPlatforms(): void
    {
        $this->platforms = Cache::rememberForever('platform_modules', static function () {
            if (!DBUtilities::isPlatformLoaded()) {
                return new Collection();
            }

            // Artisan::call('module:persist-to-table');
            // Artisan::call('module:persist-to-table');

            return Platform::query()
                ->select(['id', 'slug', 'name_en', 'name_fa', 'type', 'is_active', 'is_expanded'])
                ->get();
        });

        foreach ($this->platforms as $key => $value) {
            if (\in_array($value->slug, $this->defaultEnables, true)) {
                $this->platforms[$key]->is_active = 1;
            }
        }
    }
}
