<?php

namespace App\Providers;

use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Gate;

class HorizonServiceProvider extends \Laravel\Horizon\HorizonServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Register the Horizon gate.
     *
     * This gate determines who can access Horizon in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewHorizon', function (User $user) {
            return true;
        });
    }
}
