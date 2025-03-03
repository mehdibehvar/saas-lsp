<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Console\Commands\CodeCheckers;

use Illuminate\Console\Command;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Utilities\DirectoriesHelper;

class ChurnChecker extends Command
{
    protected $signature = 'code:churn-checker {files?}';
    protected $description = 'Helps discover good candidates for refactoring';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(DirectoriesHelper $directoriesHelper)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $dirs = $this->getDirectoriesToCheck($directoriesHelper);
        $commandTemplate = 'vendor/bin/churn run -c standards/churn.yml %s';

        $this->info('Running churn checker with template: ' . $commandTemplate);

        foreach ($dirs as $dir) {
            if ($this->shouldSkipDirectory($dir)) {
                continue;
            }

            $this->info('------ >>> Running on: ' . $dir);
            $this->runChurnChecker($dir, $commandTemplate);
        }

        $this->info('Done');
    }

    private function getDirectoriesToCheck(DirectoriesHelper $directoriesHelper): array
    {
        $dirs = $this->argument('files');

        if (empty($dirs)) {
            return $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        }

        return (array) $dirs;
    }

    private function shouldSkipDirectory(string $dir): bool
    {
        return str_contains($dir, 'Docs');
    }

    private function runChurnChecker(string $dir, string $commandTemplate): void
    {
        $command = explode(' ', sprintf(base_path($commandTemplate), $dir));
        $process = new Process($command);
        $process->setTimeout(null); // Disable timeout
        $process->run();

        if (! $process->isSuccessful()) {
            $this->error('You need to refactor some code!');
            throw new ProcessFailedException($process);
        }

        $this->handleProcessOutput($process->getOutput());
    }

    private function handleProcessOutput(string $output): void
    {
        $result = explode("\n", trim($output));
        if (count($result) > 8) {
            $this->warn($output);
        }
    }
}
