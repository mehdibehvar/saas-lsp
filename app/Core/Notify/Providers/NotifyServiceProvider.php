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

use App\Core\Notify\Services\Notification\Commands\NotificationScanner;
use App\Core\Notify\Services\Notification\Commands\RetryFailedNotification;
use App\Core\Notify\Services\SmsCode\Listeners\Handlers\SubmitUserResponseAfterReceivedSmsCode;
use App\Core\Notify\Services\SmsCode\Listeners\SmsCodeReceivedHandler;
use App\Core\Notify\Strategies\Sms\KavenegarStrategy;
use App\Core\Notify\Strategies\Sms\SmsIrStrategy;
use App\Core\Notify\Strategies\Sms\SmsStrategy;
use App\Core\Notify\View\NotificationContentForm;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class NotifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(PolicyServiceProvider::class);
        $this->app->bind(SmsStrategy::class, static function () {
            $provider = config('services.sms.provider');

            return match ($provider) {
                'sms.ir'    => new SmsIrStrategy(),
                'kavenegar' => new KavenegarStrategy(),
                default     => throw new \Exception('Strategy not found for this SMS provider.'),
            };
        });

        $this->mergeConfigFrom(core_path('Notify/Config/notification.php'), 'notification');
    }

    public function boot(): void
    {
        $this->registerTranslations();
        $this->commands([
            NotificationScanner::class,
            RetryFailedNotification::class,
        ]);
        Blade::components([
            'notification-content-form' => NotificationContentForm::class,
        ]);

        OneTimeOperationManager::loadOperationsFrom(core_path('Notify/OneTimeOperations'));
        SmsCodeReceivedHandler::addHandler(SubmitUserResponseAfterReceivedSmsCode::class, 1);
    }

    /**
     * Register translations.
     */
    private function registerTranslations(): void
    {
        $this->loadTranslationsFrom(core_path('Notify/Resources/lang'), 'Notification');
    }
}
