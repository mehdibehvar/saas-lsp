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

namespace App\Core\Notify\Providers;

use App\Core\Notify\Services\Notifications\Commands\NotificationScanner;
use App\Core\Notify\Services\Notifications\Commands\RetryFailedNotification;
use Illuminate\Support\ServiceProvider;

class NotifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(NotifyEventServiceProvider::class);

        $this->mergeConfigFrom(core_path('Notify/Config/notification.php'), 'notification');
    }

    public function boot(): void
    {
        $this->registerTranslations();
        $this->commands([
            NotificationScanner::class,
            RetryFailedNotification::class,
        ]);
    }

    /**
     * Register translations.
     */
    private function registerTranslations(): void
    {
        $this->loadTranslationsFrom(core_path('Notification/Resources/lang'), 'Notification');
    }
}
