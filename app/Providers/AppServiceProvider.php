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

namespace App\Providers;

use App\Core\Platform\Entities\Platform;
use App\Services\Switchers\Switcher;
use Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('local')) {
            $this->app->register(IdeHelperServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->switchToActiveDatabase();
        //        Relation::enforceMorphMap([
        //            'cms_posts' => Post::class,
        //            'lms_products' => Product::class,
        //            'lms_product_items' => ProductItem::class,
        //        ]);

        // ######################################################################
        // WARNING: never put static here! macro can not access static function
        // ######################################################################
        Vite::macro('image', static function (string $asset) {
            // Get the full path of the image file
            $imagePath = base_path("resources/assets/img/{$asset}");
            if (file_exists($imagePath)) {
                return Vite::asset("resources/assets/img/{$asset}");
            }

            // Return a default value
            return 'Image not found';
        });

        $this->loadCurrentUserVariableInViews();
        $this->cachePlatformModules();
        $this->forceHttps();
        if ($this->app->environment('testing')) {
            DB::listen(static function ($query): void {
                Log::info('DB QUERY: ' . $query->sql, [
                    'bindings' => $query->bindings,
                    'time'     => $query->time,
                ]);
            });
        }

        $trans = Carbon::getTranslator();
        $trans->addResource('array', require base_path('resources/lang/fa/carbon.php'), 'fa');
        $trans->setLocale('fa');

        // issue: https://github.com/laravel/framework/pull/39210
        // solution: https://github.com/Sy-Dante/laravel-eloquent-with-not-overwritten
        Builder::macro(
            'withNotOverwritten',
            function ($relations, $callback = null) {
                // @var Builder $this
                if ($callback instanceof \Closure) {
                    $prepareEagerLoads = $this->parseWithRelations(
                        [
                            $relations => $callback,
                        ]
                    );
                } else {
                    $prepareEagerLoads = $this->parseWithRelations(
                        \is_string($relations) ? \func_get_args() : $relations
                    );
                }

                $eagerLoads = $this->getEagerLoads();

                // Not Overwritten eagerLoad
                foreach ($prepareEagerLoads as $name => $constraints) {
                    // Already exists relationships?
                    if (isset($eagerLoads[$name])) {
                        // Ignore
                        unset($prepareEagerLoads[$name]);
                    }
                }

                return $this->setEagerLoads(array_merge($eagerLoads, $prepareEagerLoads));
            }
        );
    }

    private function loadCurrentUserVariableInViews(): void
    {
        view()->composer('*', static function ($view): void {
            $view->with('current_user', Auth::user());
        });
    }

    private function forceHttps(): void
    {
        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }
    }

    // TODO: remove core platform table.
    private function cachePlatformModules(): void
    {
        if (!Schema::hasTable('core_platform')) {
            return;
        }
        if (!Cache::get('platform_modules')) {
            if (Platform::query()->count() > 1) {
                Cache::forever('platform_modules', Platform::all());
            }
        }

        if (Cache::get('platform_modules')) {
            $modules = Cache::get('platform_modules');
            if (null !== $modules && $modules->count() !== Platform::query()->count()) {
                Cache::delete('platform_modules');
                Cache::forever('platform_modules', Platform::all());
            }
        }
    }

    private function switchToActiveDatabase(): void
    {
        Switcher::databases()->applyActiveDatabase();
    }
}
