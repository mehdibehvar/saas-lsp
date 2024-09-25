<?php

namespace App\Logging;

use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Sentry\Laravel\Facade;
use Sentry\Monolog\Handler as SentryHandler;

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
        $defaultHandler = new StreamHandler(
            storage_path('logs/laravel.log'),
            $this->getLevel($config)
        );
        $logger->pushHandler($defaultHandler);

        if (app()->runningInConsole()) {
            $sentryHandler = new SentryHandler(Facade::setSpan(null));
            $logger->pushHandler($sentryHandler);

            return $logger;
        }

        $logger->pushHandler(new QueueHandler());

        return $logger;
    }

    private function getLevel(array $config): int
    {
        return match ($config['level']) {
            'debug' => Logger::DEBUG,
            'info' => Logger::INFO,
            'notice' => Logger::NOTICE,
            'warning' => Logger::WARNING,
            'error' => Logger::ERROR,
            'critical' => Logger::CRITICAL,
            'alert' => Logger::ALERT,
            'emergency' => Logger::EMERGENCY,
        };
    }
}
