<?php

namespace App\Logging;

use Monolog\Handler\AbstractProcessingHandler;

class QueueHandler extends AbstractProcessingHandler
{
    protected function write(array $record): void
    {
        ProcessLog::dispatch($record);
    }
}
