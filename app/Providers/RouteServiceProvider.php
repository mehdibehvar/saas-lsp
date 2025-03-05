<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\APIRoutesRateLimiter;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/';
    private const SIDES = ['admin', 'client'];

    public function boot()
    {
        $this->configureRateLimiting();
        $this->registerRoutes();
    }

    private function configureRateLimiting(): void
    {
        (new APIRoutesRateLimiter())->configure();
    }

    private function registerRoutes(): void
    {
        $this->registerCoreRoutes();
        $this->loadModuleRoutes();
    }

    private function registerCoreRoutes(): void
    {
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
    }

    private function loadModuleRoutes(): void
    {
        if (!$this->shouldLoadModuleRoutes()) {
            return;
        }

        $this->validateModuleRoutes();
        $this->processModuleRoutes();
    }

    private function shouldLoadModuleRoutes(): bool
    {
        return static::class !== __CLASS__;
    }

    private function validateModuleRoutes(): void
    {
        if (!property_exists($this, 'mapRoutesModule') || empty($this->mapRoutesModule)) {
            throw new \InvalidArgumentException('Route service provider must implement mapRoutesModule property.');
        }
    }

    private function processModuleRoutes(): void
    {
        $module = $this->extractModuleName();

        foreach ($this->mapRoutesModule as $subModule => $versions) {
            $this->registerSubModuleRoutes($module, $subModule, $versions);
        }

        $this->invokeOptionalMapMethod();
    }

    private function extractModuleName(): string
    {
        $module = Str::between(static::class, 'Modules\\', '\\Providers');
        return Str::startsWith($module, 'App\Core') ? 'Core' : $module;
    }

    private function registerSubModuleRoutes(string $module, string $subModule, array $versions): void
    {
        $lowerModule = Str::lower($module);
        $lowerSubModule = Str::lower($subModule);
        $routeModule = $this->determineRouteModule($lowerModule, $lowerSubModule);

        foreach ($versions as $version) {
            foreach (self::SIDES as $side) {
                $routeDetails = $this->prepareRouteDetails(
                    $module, 
                    $subModule, 
                    $side, 
                    $version, 
                    $lowerModule, 
                    $lowerSubModule
                );

                Route::prefix("api/{$side}/{$version}/{$routeModule}/")
                    ->middleware('api')
                    ->name($routeDetails['routeName'])
                    ->group($routeDetails['directory']);
            }
        }
    }

    private function determineRouteModule(string $lowerModule, string $lowerSubModule): string
    {
        return $lowerModule === 'core' 
            ? $lowerSubModule 
            : $lowerModule;
    }

    private function prepareRouteDetails(
        string $module, 
        string $subModule, 
        string $side, 
        string $version, 
        string $lowerModule, 
        string $lowerSubModule
    ): array {
        return [
            'directory' => $this->resolveRouteDirectory($module, $subModule, $side, $version),
            'routeName' => $this->generateRouteName($lowerModule, $lowerSubModule) . "api.{$side}.{$version}."
        ];
    }

    private function resolveRouteDirectory(
        string $module, 
        string $subModule, 
        string $side, 
        string $version
    ): string {
        return match(true) {
            $module === 'Core' => 
                core_path("{$subModule}/Routes/api/{$side}/{$version}.php"),
            $module === $subModule => 
                module_path($module, "Routes/api/{$side}/{$version}.php"),
            default => 
                module_path($module, "{$subModule}/Routes/api/{$side}/{$version}.php")
        };
    }

    private function generateRouteName(string $lowerModule, string $lowerSubModule): string
    {
        return $lowerModule === $lowerSubModule 
            ? "{$lowerModule}." 
            : "{$lowerModule}.{$lowerSubModule}.";
    }

    private function invokeOptionalMapMethod(): void
    {
        if (method_exists($this, 'map')) {
            $this->map();
        }
    }
}