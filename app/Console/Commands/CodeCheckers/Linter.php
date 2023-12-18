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

class Linter extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'code:run-linters {fixAction=with-fix} {files?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'run all linters';

    /**
     * @var array linters list of all linters commands
     */
    private array $linters = [];

    /**
     * Create a new command instance.
     */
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

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle(
        DirectoriesHelper $directoriesHelper
    ) {
        ini_set('memory_limit', '-1');

        $dirs = $this->argument('files');
        if (empty($dirs)) {
            $dirs = $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        }

        $fixAction = $this->argument('fixAction') === 'with-fix' ? '--fix' : '';

        foreach ($this->linters as $index => $linter) {
            $linter = str_replace('[[--fix]]', $fixAction, $linter);
            $this->info('run linter: ' . $linter);

            foreach ($dirs as $dir) {
                if (strpos('Docs', $dir) !== false) {
                    continue;
                }
                $this->runLinter($dir, $linter);
            }

            // $this->info($process->getOutput());
            $this->info('--------------------------------------------------------------------------------------------');
            $this->info('--------------------------------------------------------------------------------------------');
        }

        $this->info('linters done');
    }

    private function runLinter($fileOrDirectory, $linter): void
    {
        // $fixConst = "find %s -type f -name '*.php' -not -path 'app/Docs/*' -not -path 'app/Console/*' -exec sed -i 's/const/const/g'  {} \\;";

        $this->info(' ------ >>> run on: ' . $fileOrDirectory);

        // $fixConstCommand = [sprintf($fixConst, $fileOrDirectory)];
        $linterCommand = explode(' ', sprintf($linter, $fileOrDirectory));

        $process = new Process($linterCommand);
        $process->run();

        // $fixConstProcess = new Process($fixConstCommand);
        // $fixConstProcess->run();

        if (! $process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        // if (!$fixConstProcess->isSuccessful()) {
        //     throw new ProcessFailedException($fixConstProcess);
        // }

        unset($process, $fileOrDirectory, $fixConstProcess, $fixConstCommand, $linterCommand);
    }
}
