<?php

namespace App\Core\Notify\Providers;

use Illuminate\Support\ServiceProvider;

class NotifyServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->register(NotifyEventServiceProvider::class);
    }

    public function boot()
    {
        $this->registerTranslations();
    }

    /**
     * Register translations.
     */
    private function registerTranslations(): void
    {
        $this->loadTranslationsFrom(core_path('Notification/Resources/lang'), 'Notification');
    }
}
