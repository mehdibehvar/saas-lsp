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
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Utilities\DirectoriesHelper;

class ChurnChecker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'code:churn-checker {files?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Helps discover good candidates for refactoring';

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

        $dirs = $this->argument('files');
        if (empty($dirs)) {
            $dirs = $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        }

        $cheker = 'vendor/bin/churn run -c standards/churn.yml %s';
        $this->info('run formatter: ' . $cheker);
        $command = base_path($cheker);

        foreach ($dirs as $dir) {
            if (strpos('Docs', $dir) !== false) {
                continue;
            }

            $this->info(' ------ >>> run on: ' . $dir);

            $formatterCommand = explode(' ', sprintf($command, $dir));

            $process = new Process($formatterCommand);
            $process->run();

            if (! $process->isSuccessful()) {
                $this->error('you need refactor some code!');
                throw new ProcessFailedException($process);
            }

            $result = explode("\n", trim($process->getOutput()));
            if (\count($result) > 8) {
                $this->warn($process->getOutput());
            }
        }

        $this->info('Done');
    }
}
