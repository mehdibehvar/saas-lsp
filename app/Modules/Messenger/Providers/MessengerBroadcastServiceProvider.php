<?php

namespace App\Modules\Messenger\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class MessengerBroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Broadcast::routes([
            'middleware' => ['auth:sanctum'],
        ]);

        require module_path('Messenger', 'Conversation/Routes/channels.php');
    }
}
