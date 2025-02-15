<?php

declare(strict_types=1);

namespace App\Logging;

use Monolog\Handler\AbstractProcessingHandler;

class QueueHandler extends AbstractProcessingHandler
{
    protected function write(array $record): void
    {
        ProcessLog::dispatch($record);
    }
}
