<?php

declare (strict_types = 1);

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
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'code:run-formatters {fixAction=with-fix} {files?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'code formatter';

    /**
     * list of all formatters commands.
     *
     * @var string[]
     */
    private $formatters = [
        'vendor/bin/php-cs-fixer --config=standards/formatter/.php-cs-fixer.dist.php %s %s',
        'vendor/bin/phpcbf --standard=standards/formatter/slevomat_ruleset.xml --extensions=php --tab-width=4 -sp %s',
        'vendor/bin/phpcs --standard=standards/formatter/slevomat_ruleset.xml --extensions=php --tab-width=4 -sp %s',
    ];

    private $retryLog = [];

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle(
        DirectoriesHelper $directoriesHelper
    ) {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $allDirs   = $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        $fixAction = $this->argument('fixAction') === 'with-fix' ? 'fix' : '';

        foreach ($this->formatters as $linter) {
            if (count(explode('%s', $linter)) > 2) {
                $linter = sprintf($linter, $fixAction, '%s');
            }
            $this->info('run formatter: ' . $linter);
            $command = base_path($linter);

            $files       = $this->argument('files');
            $errors = [];
            if (!empty($files)) {
                if (is_string($files)) {
                    $files = [$files];
                }

                foreach ($files as $file) {
                    $error = $this->runFormatter($file, $command);
                    if (!is_null($error)) {
                        $errors[] = $error;
                    }
                }
            } else {
                foreach ($allDirs as $dir) {
                    $error = $this->runFormatter($dir, $command);
                    if (!is_null($error)) {
                        $errors[] = $error;
                    }
                }
            }

            // $this->info($process->getOutput());
            if(!empty($errors)) {
                $this->warn('We have '.count($errors) .' errors:');
                $this->error(implode("\n - ", $errors));
                return 1; // EXIT code 1
            }
            $this->info('--------------------------------------------------------------------------------------------');
            $this->info('--------------------------------------------------------------------------------------------');
        }
    }

    private function runFormatter($fileOrDirectory, $command): ?string
    {
        $this->info(' ------ >>> run on: ' . $fileOrDirectory);

        $formatterCommand = explode(' ', sprintf($command, $fileOrDirectory));

        $process = new Process($formatterCommand);
        $process->run();

        if (!$process->isSuccessful()) {
            if (strpos($command, 'phpcbf') !== false) {
                $result = explode("\n", trim($process->getOutput()));
                if ((int) substr(trim($result[8]), -1) === 0) {
                    return null;
                }
            }

            // throw new ProcessFailedException($process);
            if(!isset($this->retryLog[$fileOrDirectory])) {
                $this->retryLog[$fileOrDirectory] = $fileOrDirectory;
                return $this->runFormatter($fileOrDirectory, $command);
            }
            $this->error($process->getOutput());

            return $process->getOutput();
        }

        return null;
    }
}
