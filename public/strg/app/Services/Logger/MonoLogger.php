<?php

namespace App\Services\Logger;

use App\Contract\Service;
use Monolog\ErrorHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

/**
 * @property-read Logger $logger
 */
class MonoLogger implements Service
{
    protected $logger;

    public function __construct()
    {
        $this->logger = new Logger('default');
    }

    /**
     * @throws \Exception
     */
    public function init()
    {
        $logFile = $this->getLogFile();

        $streamHandler = new StreamHandler(
            $logFile,
            \config('logger.level')
        );
        $this->logger->pushHandler($streamHandler);

        $handler = new ErrorHandler($this->logger);
        $handler->registerErrorHandler(\config('logger.error_handlers'), true);
        $handler->registerFatalHandler(\config('logger.fatal_handlers'));
    }

    public function log(string $message, int $level = Logger::INFO)
    {
        $this->logger->log($level, $message);
    }

    public function error($message, array $context = array())
    {
        $this->logger->error($message, $context);
    }

    private function getLogFile()
    {
        $logFile = \config('logger.log_file');
        if (! file_exists($logFile)) {
            $file = fopen($logFile, "w");
            fclose($file);
        }

        return $logFile;
    }
}
