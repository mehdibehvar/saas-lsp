<?php
namespace App\Core\Media\Utilities;

use App\Core\Media\Utilities\Contracts\MediaTimeLoggerService;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Support\Facades\Log;

class MediaTimeLogger implements MediaTimeLoggerService
{
    private static array $timers = [];

    private static array $logs = [];

    private static ?self $instance = null;

    private static ?BaseModelContract $entity = null;

    public static function getInstance(?BaseModelContract $entity = null): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
            self::$entity = $entity;
            register_shutdown_function([self::$instance, 'log']);
        }

        return self::$instance;
    }

    // Start a timer for a specific process
    public function start(string $processName): self
    {
        if (!isset(self::$timers[$processName])) {
            self::$timers[$processName] = [
                'start_time' => microtime(true),
                'duration' => null,
            ];
        }

        return $this;
    }

    public function finish(string $processName): void
    {
        if (isset(self::$timers[$processName]) && self::$timers[$processName]['duration'] === null) {
            $endTime = microtime(true);
            $startTime = self::$timers[$processName]['start_time'];
            $duration = $endTime - $startTime;
            self::$timers[$processName]['duration'] = $duration;
        }
    }

    public function addLog(string $key, string $message): void
    {
        self::$logs[$key] = $message;
    }

    public function log(): void
    {
        $logMessages = [];
        if (empty(self::$timers) && empty(self::$logs)) {
            return;
        }

        foreach (self::$timers as $processName => $timer) {
            if ($timer['duration'] !== null) {
                $logMessages[] = "Process '{$processName}' finished and took {$timer['duration']} seconds.";
            } else {
                $elapsed = microtime(true) - $timer['start_time'];
                $logMessages[] = "Process '{$processName}' is still running and has taken {$elapsed} seconds so far.";
            }
        }

        foreach (self::$logs as $key => $message) {
            $logMessages[] = "'{$key}': {$message}";
        }

        $logKey = self::$entity ? self::$entity->getMorphClass() . "-" . self::$entity->id : 'MediaTimeLogger';
        if (config('media.time_logger_enable')) {
            Log::debug($logKey . ": " , $logMessages);
        }

        self::$timers = [];
        self::$logs = [];
    }

    public function __destruct()
    {
        $this->log();
    }
}
