<?php

namespace App\Logging;

use Monolog\Handler\StreamHandler;
use Monolog\Handler\WhatFailureGroupHandler;
use Monolog\Logger;
use Sentry\Monolog\Handler as SentryHandler;
use Sentry\Laravel\Facade;

class SentryAndDefaultHandler
{
    /**
     * Create a custom Monolog instance.
     *
     * @return \Monolog\Logger
     */
    public function __invoke(array $config)
    {
        $logger = new Logger('sentry_and_default');

        // Handler for Sentry
        $sentryHandler = new SentryHandler(Facade::setSpan(null));

        // Default handler (e.g., local log file)
        $defaultHandler = new StreamHandler(storage_path('logs/laravel.log'), Logger::DEBUG);

        // Use WhatFailureGroupHandler to ensure both handlers are called, even if one fails
        $groupHandler = new WhatFailureGroupHandler([$sentryHandler, $defaultHandler]);

        // Push handler to the logger
        $logger->pushHandler($groupHandler);

        return $logger;
    }
}
