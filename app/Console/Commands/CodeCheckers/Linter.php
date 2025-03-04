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
use Symfony\Component\Process\Process;
use Utilities\DirectoriesHelper;

class Linter extends Command
{
    protected $signature = 'code:run-linters {fixAction=with-fix} {files?}';

    protected $description = 'Run all linters';

    private array $linters;

    private array $retryLog = [];

    public function __construct()
    {
        parent::__construct();

        $this->linters = [
            base_path('vendor/wapmorgan/php-code-fixer/bin/phpdd %s'),
            base_path('vendor/bin/ecs check [[--fix]] %s --config=standards/common.php'),
            base_path('vendor/bin/ecs check [[--fix]] %s --config=standards/clean-code.php'),
            base_path('vendor/bin/ecs check [[--fix]] %s --config=standards/psr12.php'),
            base_path('vendor/bin/ecs check [[--fix]] %s --config=standards/php.php'),
            base_path('vendor/bin/ecs check [[--fix]] %s --config=standards/laravel.php'),
            base_path('vendor/bin/phpmd --strict %s gitlab standards/phpmd_rulset.xml'),
            // base_path('vendor/bin/ecs check [[--fix]] %s  --config=vendor/symplify/easy-coding-standard/config/set/common/docblock.yaml'),
            // 'php71' => base_path('vendor/bin/ecs check [[--fix]] %s  --config vendor/symplify/easy-coding-standard/config/php71.yml'),
            // "find app/ -type f -name '*.php' -not -path 'app/Docs/*' -not -path 'app/Console/*' -exec sed -i 's/const/const/g'  {} \;",
        ];
    }

    public function handle(DirectoriesHelper $directoriesHelper)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $dirs = $this->getDirectoriesToLint($directoriesHelper);
        $fixAction = $this->getFixAction();

        foreach ($this->linters as $linter) {
            $this->runLinterOnDirectories($linter, $dirs, $fixAction);
        }

        $this->info('Linters completed successfully.');
    }

    private function getDirectoriesToLint(DirectoriesHelper $directoriesHelper): array
    {
        $files = $this->argument('files');

        if (empty($files)) {
            return $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        }

        return (array) $files;
    }

    private function getFixAction(): string
    {
        return $this->argument('fixAction') === 'with-fix' ? '--fix' : '';
    }

    private function runLinterOnDirectories(
        string $linter,
        array  $dirs,
        string $fixAction
    ): void {
        $linterCommandTemplate = str_replace('[[--fix]]', $fixAction, $linter);
        $this->info('Running linter: '.$linterCommandTemplate);

        $errors = [];

        foreach ($dirs as $dir) {
            if ($this->shouldSkipDirectory($dir)) {
                continue;
            }

            $error = $this->runLinter($dir, $linterCommandTemplate);
            if ($error !== null) {
                $errors[] = $error;
            }
        }

        $this->handleErrors($errors);
    }

    private function shouldSkipDirectory(string $dir): bool
    {
        return str_contains($dir, 'Docs');
    }

    private function runLinter(string $fileOrDirectory, string $linter): ?string
    {
        // $fixConst = "find %s -type f -name '*.php' -not -path 'app/Docs/*' -not -path 'app/Console/*' -exec sed -i 's/const/const/g'  {} \\;";
        $this->info(' ------ >>> Running on: '.$fileOrDirectory);

        $linterCommand = $this->prepareLinterCommand($fileOrDirectory, $linter);
        $process = new Process($linterCommand);
        $process->setTimeout(null); // Disable timeout
        $process->run();

        if (! $process->isSuccessful()) {
            return $this->handleFailedProcess($fileOrDirectory, $linter, $process);
        }

        return null;
    }

    private function prepareLinterCommand(string $fileOrDirectory, string $linter): array
    {
        // $fixConstCommand = [sprintf($fixConst, $fileOrDirectory)];
        return explode(' ', sprintf($linter, $fileOrDirectory));
    }

    private function handleFailedProcess(
        string  $fileOrDirectory,
        string  $linter,
        Process $process
    ): ?string {
        if (! isset($this->retryLog[$fileOrDirectory])) {
            $this->retryLog[$fileOrDirectory] = true;

            return $this->runLinter($fileOrDirectory, $linter);
        }

        $this->error($process->getOutput());

        return $process->getOutput();
    }

    private function handleErrors(array $errors): void
    {
        if (empty($errors)) {
            $this->info(str_repeat('-', 92));

            return;
        }
        $this->warn('We have '.count($errors).' errors:');
        $this->error(implode("\n - ", $errors));

        $resp = $this->choice(
            "We have an error! Do you want to continue?",
            [
                'y' => 'yes',
                'n' => 'no',
            ]
        );

        if ($resp === 'n') {
            exit(parent::FAILURE);
        }
    }
}
