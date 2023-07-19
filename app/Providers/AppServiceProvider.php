<?php

namespace App\Providers;

use App\Modules\CMS\Entities\Post;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider;
use App\Core\General\Services\Authentication\CustomRequestValidation;
use App\Core\Platform\Entities\Platform;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if ($this->app->environment('local')) {
            $this->app->register(IdeHelperServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
//        Relation::enforceMorphMap([
//            'cms_posts' => Post::class,
//            'lms_products' => Product::class,
//            'lms_product_items' => ProductItem::class,
//        ]);

        $this->loadCurrentUserVariableInViews();
        $this->cachePlatformModules();
        $this->forceHttps();
        $this->registerCustomValidations();
        if ($this->app->environment('testing')) {
            DB::listen(function ($query) {
                Log::info('DB QUERY: ' . $query->sql, [
                    'bindings' => $query->bindings,
                    'time' => $query->time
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
            if ($modules->count() != Platform::query()->count()) {
                Cache::delete('platform_modules');
                Cache::forever('platform_modules', Platform::all());
            }
        }
    }
}
