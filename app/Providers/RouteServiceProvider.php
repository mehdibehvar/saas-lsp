<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\APIRoutesRateLimiter;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/';

    public function boot()
    {
        (new APIRoutesRateLimiter())->configure();

        $this->routes(function () {
            Route::prefix('api/v1')
                ->middleware('api')
                ->group(base_path('routes/api.php'));

            Route::prefix('api/client/v3')
                ->middleware('api')
                ->group(base_path('routes/api/client/v3.php'));

            Route::prefix('api/admin/v3')
                ->middleware('api')
                ->group(base_path('routes/api/admin/v3.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });

        $this->loadModuleRoutes();
    }

    private function loadModuleRoutes()
    {
        if (static::class === __CLASS__) {
            return;
        }

        if (! property_exists($this, 'mapRoutesModule') || empty($this->mapRoutesModule)) {
            throw new \Exception('every route service provider implement mapRoutesModule property.');
        }

        $module = str(static::class)->between('Modules\\', '\\Providers')->value();
        if (str($module)->startsWith('App\Core')) {
            $module = 'Core';
        }
        
        $lowerModule = str($module)->lower()->value();
        foreach ($this->mapRoutesModule as $subModule => $versions) {
            $lowerSubModule = str($subModule)->lower()->value();
            $routeModule = $lowerModule;
            if($lowerModule === 'core') {
                $routeModule = $lowerSubModule;
            }

            foreach ($versions as $version) {
                foreach (['admin', 'client'] as $side) {
                    [$dir, $routeName] = $this->getRoutePathModule($module, $subModule, $side, $version, $lowerModule, $lowerSubModule);
                    Route::prefix("api/{$side}/{$version}/{$routeModule}/")
                        ->middleware('api')
                        ->name($routeName."api.{$side}.{$version}.")
                        ->group($dir);
                }
            }
        }

        if (method_exists($this, 'map')) {
            $this->map();
        }
    }

    private function getRoutePathModule(string $module, string $subModule, string $side, string $version, string $lowerModule, string $lowerSubModule): array
    {
        if ($module === 'Core') {
            $dir = core_path("{$subModule}/Routes/api/{$side}/{$version}.php");
        } else {
            $dir = module_path($module, "{$subModule}/Routes/api/{$side}/{$version}.php");
        }
        $routeName = "{$lowerModule}.{$lowerSubModule}.";
        if ($lowerModule === $lowerSubModule) {
            if ($module === 'Core') {
                $dir = core_path("Routes/api/{$side}/{$version}.php");
            } else {
                $dir = module_path($module, "Routes/api/{$side}/{$version}.php");
            }
            $routeName = "{$lowerModule}.";
        }

        return [$dir, $routeName];
    }
}
