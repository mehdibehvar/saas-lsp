<?php

namespace App\Logging;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Sentry\Laravel\Facade;
use Sentry\Laravel\Facade\Sentry;
use Sentry\Monolog\Handler as SentryHandler;

class ProcessLog implements ShouldQueue
{
    use Dispatchable;
    use Queueable;
    use InteractsWithQueue;
    public function __construct(
        public array $logData
    ) {
    }

    public function handle(): void
    {
        $logger = new Logger('sentry_and_default');
        $sentryHandler = new SentryHandler(Facade::setSpan(null));
        $defaultHandler = new StreamHandler(storage_path('logs/laravel.log'), Logger::DEBUG);
        $logger->pushHandler($sentryHandler);
        $logger->pushHandler($defaultHandler);

        $logger->log(
            $this->logData['level'],
            $this->logData['message'],
            $this->logData['context']
        );
    }
}
