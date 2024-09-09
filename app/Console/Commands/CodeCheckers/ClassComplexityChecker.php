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

class ClassComplexityChecker extends Command
{
    protected $signature = 'code:class-complexity-checker';
    protected $description = 'Check complexity and LOC of classes';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @throws \Exception
     */
    public function handle(DirectoriesHelper $directoriesHelper)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $allDirs = $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        $commandTemplate = 'vendor/bin/phploc %s | grep \'  Average Complexity per Class                   \'';

        $this->info('Running formatter with template: ' . $commandTemplate);

        foreach ($allDirs as $dir) {
            if ($this->shouldSkipDirectory($dir)) {
                continue;
            }

            $this->info('------ >>> Running on: ' . $dir);

            foreach ($this->getPhpFilesInDirectory($dir) as $class) {
                $this->checkClassComplexity($class, $commandTemplate);
            }
        }

        $this->info('Done');
    }

    private function shouldSkipDirectory(string $dir): bool
    {
        return str_contains($dir, 'Docs');
    }

    private function getPhpFilesInDirectory(string $dir): array
    {
        return glob($dir . '*.php');
    }

    /**
     * @throws \Exception
     */
    private function checkClassComplexity(string $class, string $commandTemplate): void
    {
        $command = [sprintf(base_path($commandTemplate), $class)];
        $process = new Process($command);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $result = $this->extractComplexityFromOutput($process->getOutput());

        if ($result > 12) {
            $this->error($class . ' has excessive complexity (more than 12): ' . $result);
            throw new \Exception('Refactor required due to high complexity.');
        }
    }

    private function extractComplexityFromOutput(string $output): float
    {
        return (float) explode('Average Complexity per Class', trim($output))[1];
    }
}
