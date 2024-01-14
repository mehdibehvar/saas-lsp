<?php

declare(strict_types=1);

namespace App\Providers;

use App\Core\General\Services\Authentication\CustomRequestValidation;
use App\Core\Platform\Entities\Platform;
use Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider;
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
    public function register()
    {
        if ($this->app->environment('local')) {
            $this->app->register(IdeHelperServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        //        Relation::enforceMorphMap([
        //            'cms_posts' => Post::class,
        //            'lms_products' => Product::class,
        //            'lms_product_items' => ProductItem::class,
        //        ]);
        Vite::macro('image', function (string $asset) {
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
        $this->registerCustomValidations();
        if ($this->app->environment('testing')) {
            DB::listen(function ($query) {
                Log::info('DB QUERY: '.$query->sql, [
                    'bindings' => $query->bindings,
                    'time' => $query->time,
                ]);
            });
        }
    }

    private function loadCurrentUserVariableInViews(): void
    {
        view()->composer('*', function ($view) {
            $view->with('current_user', Auth::user());
        });
    }

    private function forceHttps(): void
    {
        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }
    }

    private function registerCustomValidations(): void
    {
        (new CustomRequestValidation())->extendValidation();
    }

    private function cachePlatformModules(): void
    {
        if (! Schema::hasTable('core_platform')) {
            return;
        }
        if (! Cache::get('platform_modules')) {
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
}
