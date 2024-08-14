<?php

declare (strict_types=1);

namespace App\Console\Commands\CodeCheckers;

use Illuminate\Console\Command;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

final class PhpMetrics extends Command
{
    protected $signature = 'run:php-metrics';

    protected $description = 'Run all php-metrics';

    private const MEMORY_LIMIT = '-1';

    private const EXECUTION_TIME = '0';

    private const PROCESS_TIMEOUT = 1000000000000;

    private const BASE_TEMPLATE = '<h1>LSP app php-metrics</h1><hr/><hr/>';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->setIniConfigurations();
        $this->initializeMetricsReport();

        $directories = $this->getAllSubDirectories(base_path('app/'), '/');
        foreach ($directories as $dir) {
            $this->processDirectory($dir);
        }
    }

    private function setIniConfigurations(): void
    {
        ini_set('memory_limit', self::MEMORY_LIMIT);
        ini_set('max_execution_time', self::EXECUTION_TIME);
    }

    private function initializeMetricsReport(): void
    {
        $initialReport = "'".self::BASE_TEMPLATE."'";
        $this->executeProcess(
            [
                'echo', $initialReport, '>',
                public_path('status/metrix093/index.html'),
            ]
        );
    }

    private function processDirectory(string $dir): void
    {
        $dirTitle = str_replace(base_path(), '', $dir);
        $publicURL = url('status/metrix'.$dirTitle.'all/index.html');
        $publicPath = public_path('status/metrix'.$dirTitle);

        $this->createDirectories($publicPath);
        $this->runPhpMetrics($dir, $publicPath);
        $this->updateIndexFile($publicURL, $dirTitle);
    }

    private function createDirectories(string $path): void
    {
        $this->executeProcess(['mkdir', '-p', $path.'all']);
        $this->executeProcess(['mkdir', '-p', $path.'classes']);
    }

    private function runPhpMetrics(string $dir, string $publicPath): void
    {
        $command = ['php', base_path('vendor/bin/phpmetrics'), '--report-html='.$publicPath.'all', $dir];
        $this->executeProcess($command);
    }

    private function updateIndexFile(string $publicURL, string $dirTitle): void
    {
        $linkTemplate = "'<ol><a href=\"{$publicURL}\">{$dirTitle}</a></ol>'";
        $this->executeProcess(['echo', $linkTemplate, '>>', public_path('status/metrix/index.html')]);
    }

    private function executeProcess(array $command): void
    {
        $process = new Process(
            $command,
            null,
            null,
            null,
            self::PROCESS_TIMEOUT
        );
        $process->run();

        if (! $process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
    }

    private function getAllSubDirectories(string $directory, string $directorySeparator): array
    {
        $dirs = array_map(
            function ($item) use ($directorySeparator) {
                if (strlen($item) > 1 && ! str_contains($item, 'vendor')) {
                    return $item.$directorySeparator;
                }
            },
            array_filter(glob($directory.'*'), 'is_dir')
        );

        foreach ($dirs as $dir) {
            if ($dir !== null && strlen($dir) > 1 && ! str_contains($dir, 'vendor')) {
                $dirs = array_merge(
                    $dirs,
                    $this->getAllSubDirectories($dir, $directorySeparator)
                );
            }
        }

        return array_filter($dirs);
    }
}
