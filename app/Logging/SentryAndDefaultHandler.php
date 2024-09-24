<?php

namespace App\Logging;

use Monolog\Logger;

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
        $logger->pushHandler(new QueueHandler());

        return $logger;
    }
}
