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

class Formatter extends Command
{
    protected $signature = 'code:run-formatters {fixAction=with-fix} {files?}';

    protected $description = 'Code formatter';

    private array $formatters = [
        'vendor/bin/php-cs-fixer --config=standards/formatter/.php-cs-fixer.dist.php %s %s',
        'vendor/bin/phpcbf --standard=standards/formatter/slevomat_ruleset.xml --extensions=php --tab-width=4 -sp %s',
        'vendor/bin/phpcs --standard=standards/formatter/slevomat_ruleset.xml --extensions=php --tab-width=4 -sp %s',
    ];

    private array $retryLog = [];

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(DirectoriesHelper $directoriesHelper)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $directories = $this->getDirectoriesToCheck($directoriesHelper);
        $fixAction = $this->argument('fixAction') === 'with-fix' ? 'fix' : '';

        foreach ($this->formatters as $formatter) {
            $this->runFormatterOnDirectories($formatter, $directories, $fixAction);
        }
    }

    private function getDirectoriesToCheck(DirectoriesHelper $directoriesHelper): array
    {
        $files = $this->argument('files');

        if (empty($files)) {
            return $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        }

        return (array) $files;
    }

    private function runFormatterOnDirectories(
        string $formatter,
        array  $directories,
        string $fixAction
    ): void {
        $formatterCommandTemplate = $this->prepareFormatterCommandTemplate($formatter, $fixAction);
        $this->info('Running formatter: '.$formatterCommandTemplate);

        $errors = [];

        foreach ($directories as $directory) {
            $error = $this->runFormatter($directory, $formatterCommandTemplate);
            if ($error !== null) {
                $errors[] = $error;
            }
        }

        $this->handleErrors($errors);
    }

    private function prepareFormatterCommandTemplate(
        string $formatter,
        string $fixAction
    ): string {
        return count(explode('%s', $formatter)) > 2
            ? sprintf($formatter, $fixAction, '%s')
            : sprintf($formatter, '%s');
    }

    private function runFormatter(
        string $fileOrDirectory,
        string $commandTemplate
    ): ?string {
        $this->info(' ------ >>> Running on: '.$fileOrDirectory);

        $command = $this->createProcessCommand($fileOrDirectory, $commandTemplate);
        $process = new Process($command);
        $process->setTimeout(null); // Disable timeout
        $process->run();

        if ($process->isSuccessful()) {
            return null;
        }

        return $this->handleFailedProcess(
            $fileOrDirectory,
            $commandTemplate,
            $process
        );
    }

    private function createProcessCommand(
        string $fileOrDirectory,
        string $commandTemplate
    ): array {
        return explode(' ', sprintf($commandTemplate, $fileOrDirectory));
    }

    private function handleFailedProcess(
        string  $fileOrDirectory,
        string  $commandTemplate,
        Process $process
    ): ?string {
        if ($this->shouldRetryProcess($commandTemplate, $process)) {
            return $this->retryProcess($fileOrDirectory, $commandTemplate);
        }

        $this->error($process->getOutput());

        return $process->getOutput();
    }

    private function shouldRetryProcess(
        string  $commandTemplate,
        Process $process
    ): bool {
        return str_contains($commandTemplate, 'phpcbf')
            && $this->isRetryable($process->getOutput());
    }

    private function isRetryable(string $output): bool
    {
        $result = explode("\n", trim($output));

        return isset($result[8]) && (int) substr(trim($result[8]), -1) !== 0;
    }

    private function retryProcess(string $fileOrDirectory, string $commandTemplate): ?string
    {
        if (isset($this->retryLog[$fileOrDirectory])) {
            return null;
        }

        $this->retryLog[$fileOrDirectory] = $fileOrDirectory;

        return $this->runFormatter($fileOrDirectory, $commandTemplate);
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
