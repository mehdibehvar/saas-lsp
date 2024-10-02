<?php

namespace App\Core\Media\Utilities;

use App\Core\Media\Enums\MediaDefaultReplacementEnum;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;

class MediaTimeLogger
{
    private static array $timers = [];
    private string $processName;
    private float $startTime;

    public static function init(): self
    {
        return new self();
    }

    public function start(string $processName): self
    {
        $this->processName = $processName;
        $this->startTime = microtime(true);
        self::$timers[$processName] = $this;
        return $this;
    }

    public function finish(): void
    {
        $endTime = microtime(true);
        $duration = $endTime - $this->startTime;
        Log::debug("Process '{$this->processName}' took {$duration} seconds.");
        unset(self::$timers[$this->processName]);
    }
}
