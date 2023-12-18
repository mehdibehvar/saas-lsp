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
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'code:class-complexity-checker';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check complexity and LOC of classes';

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

        $allDirs = $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        $linter = 'vendor/bin/phploc %s | grep \'  Average Complexity per Class                   \'';
        $this->info('run formatter: ' . $linter);
        $command = base_path($linter);

        foreach ($allDirs as $dir) {
            if (strpos('Docs', $dir) !== false) {
                continue;
            }
            $this->info(' ------ >>> run on: ' . $dir);

            foreach (glob($dir . '*.php') as $class) {
                $formatterCommand = [sprintf($command, $class)];

                $process = new Process($formatterCommand);
                $process->run();

                if (! $process->isSuccessful()) {
                    throw new ProcessFailedException($process);
                }

                $result = (float) explode('Average Complexity per Class', trim($process->getOutput()))[1];
                if ($result > 12) {
                    $this->error($class . ' has extra complexity (more than 12): ' . $result);

                    throw new \Exception('you need refactor some code');
                }
            }
        }

        $this->info('Done');
    }
}
