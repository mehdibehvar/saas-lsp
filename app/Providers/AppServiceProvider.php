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

use App\Core\General\Utilities\DBUtilities;
use App\Core\Switcher\Services\Switcher;
use App\Observers\GlobalObserver;
use App\Services\Cache\CollectCacheModel;
use App\Services\Cache\EloquentEventCacheManager;
use Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Contracts\ActivatorInterface;
use Nwidart\Modules\Exceptions\InvalidActivatorClass;
use Sentry\State\Scope;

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

        // Override Nwidart\Modules\LaravelModulesServiceProvider
        $this->app->singleton(
            ActivatorInterface::class,
            static function ($app) {
                $activator = $app['config']->get('modules.activator');
                if ('database' === $activator && !DBUtilities::isPlatformLoaded()) {
                    $activator = 'file';
                }
                $class = $app['config']->get("modules.activators.{$activator}")['class'] ?? null;

                if (null === $class) {
                    throw InvalidActivatorClass::missingConfig();
                }

                return new $class($app);
            }
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Bus::pipeThrough([
            function ($job, $next) {
                if (isset($job->queue)){
                    app('sentry')->configureScope(
                        function (Scope $scope) use ($job){
                            $scope->setTag('queue_name', $job->queue);
                        }
                    );
                }
                $next($job);
            }
        ]);

        $this->loadMacro();

        if (!DBUtilities::isPlatformLoaded()) {
            return;
        }

        $this->switchToActiveDatabase();
        //        Relation::enforceMorphMap([
        //            'cms_posts' => Post::class,
        //            'lms_products' => Product::class,
        //            'lms_product_items' => ProductItem::class,
        //        ]);

        // ######################################################################
        // WARNING: never put static here! macro can not access static function
        // ######################################################################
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

        $this->app->singleton(CollectCacheModel::class, function ($app) {
            return CollectCacheModel::getInstance();
        });
        $this->listenEloquentEvent();

        $this->registerGlobalObserver();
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

    private function switchToActiveDatabase(): void
    {
        Switcher::databases()->applyActiveDatabase();
    }

    private function listenEloquentEvent(): void
    {
        Event::listen(
            ['eloquent.created: *', 'eloquent.updated: *', 'eloquent.deleted: *'],
            static function ($eventName, array $data): void {
                resolve(EloquentEventCacheManager::class)->handle($eventName, $data[0]);
            }
        );
    }

    public function loadMacro(): void
    {
        Builder::mixin(new \App\Mixins\BuilderMixin());
        Blueprint::mixin(new \App\Mixins\BlueprintMixin());
    }

    private function registerGlobalObserver(): void
    {
        $globalObserver = new GlobalObserver();

        $events = [
            'creating', 'created', 'updating',
            'updated', 'deleting', 'deleted',
            'saving', 'saved',
        ];

        foreach ($events as $event) {
            if (method_exists($globalObserver, $event)) {
                Event::listen(
                    "eloquent.{$event}: *",
                    static function ($eventName, array $data) use ($globalObserver, $event): void {
                       $globalObserver->{$event}($data[0]);
                    }
                );
            }
        }
    }
}
