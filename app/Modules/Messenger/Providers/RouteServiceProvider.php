<?php

namespace App\Modules\Messenger\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The module namespace to assume when generating URLs to actions.
     *
     * @var string
     */
    protected $conversationNamespace = 'Modules\Messenger\Conversation\Http\Controllers';
    protected $messageNamespace = 'Modules\Messenger\Message\Http\Controllers';
    protected $reactNamespace = 'Modules\Messenger\React\Http\Controllers';
    protected $reportNamespace = 'Modules\Messenger\Report\Http\Controllers';
    protected $sharedNamespace = 'Modules\Messenger\Shared\Http\Controllers';

    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern based filters.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();

        $this->mapChannelRoutes();
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {

    }


    protected function mapChannelRoutes(){

    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
           ->namespace($this->conversationNamespace)
            ->group(module_path('Messenger', 'Conversation/Routes/api/v1.php'));

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->messageNamespace)
            ->group(module_path('Messenger', 'Message/Routes/api/v1.php'));

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->reactNamespace)
            ->group(module_path('Messenger', 'React/Routes/api/v1.php'));

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->reportNamespace)
            ->group(module_path('Messenger', 'Report/Routes/api/v1.php'));
    }
}
