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
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CodeCleanAndMetric extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'code:run-all-chekers-linters {for=diff} {path=./} {fixAction=with-fix} ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run linters, formatter and php-metrix generator';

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
    public function handle()
    {
        $files = [];
        if ($this->argument('for') === 'diff') {
            // Last changes
            exec('git config --global --add safe.directory ' . base_path());
            exec('git status --porcelain | sed s/^...//', $output);

            if (count($output) === 0) {
                // Last commit changes
                exec('git diff --name-only HEAD HEAD~1', $output);
            }
            exec('git ls-files -d', $deletedFiles);

            $files = array_diff($output, $deletedFiles);
        } elseif ($this->argument('for') === 'path') {
            $path = $this->argument('path');
            if (strpos($path, base_path()) === false) {
                $path = base_path($path);
            }

            if (is_file($path)) {
                $files[] = $path;
            } else {
                $rii   = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
                $files = [];

                foreach ($rii as $file) {
                    if ($file->isDir()) {
                        continue;
                    }

                    if ($file->getExtension() === 'php') {
                        $files[] = $file->getPathname();
                    }
                }
            }
        } elseif (str_contains($this->argument('for'), 'lastcommit')) {
            // Last commit changes
            $headCnt = explode('lastcommit', $this->argument('for'))[1] ?? 1;
            if ((int) $headCnt <= 0) {
                $headCnt = 1;
            }

            exec('git diff --name-only HEAD HEAD~' . $headCnt, $output);
            exec('git ls-files -d', $deletedFiles);

            $files = array_diff($output, $deletedFiles);
        } elseif (str_contains($this->argument('for'), 'lastmerge')) {
            // Last commit changes
            $headCnt = explode('lastmerge', $this->argument('for'))[1] ?? 1;
            if ((int) $headCnt <= 0) {
                $headCnt = 1;
            }

            exec('git diff --name-only HEAD $(git log --pretty=format:"%H" --merges -n ' . $headCnt . ')', $output);
            exec('git ls-files -d', $deletedFiles);

            $files = array_diff($output, $deletedFiles);
        }

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $this->info('start check and clean codes .......');

        foreach ($files as $key => $value) {
            $value = trim(explode('->', $value)[0]);

            if (!file_exists($value)) {
                unset($files[$key]);
            } else if (Str::is('*.php', $value) === false) {
                unset($files[$key]);
            } elseif (
                strpos($value, 'Console/Commands/CodeCheckers')
                || strpos($value, 'ecs.php') !== false
                || strpos($value, 'standards/') === 0
            ) {
                unset($files[$key]);
            } else if (is_dir($value)) {
                unset($files[$key]);
            } else {
                $files[$key] = $value;
            }
        }

        if (count($files) == 0) {
            $this->error('No files found to check! you can change your command args');
            return;
        }

        $this->info(count($files) . ' file found to check...');

        // $this->info('run install extensions');
        // $this->call('install:extensions');

        $this->info('run all linters');
        $status = $this->call('code:run-linters', [
            'fixAction' => $this->argument('fixAction'),
            'files'     => $files,
        ]);

        if ($status !== 0) {
            $resp = $this->choice(
                "we have error! do you want continue?",
                [
                    'y' => 'yes',
                    'n' => 'no',
                ]
            );

            if ($resp == 'n') {
                return 1;
            }
        }

        $this->info('check model if exists: model-method:checker');
        $status = $this->call('model-method:checker', [
            'files'     => $files,
        ]);

        if ($status !== 0) {
            $resp = $this->choice(
                "we have error! do you want continue?",
                [
                    'y' => 'yes',
                    'n' => 'no',
                ]
            );

            if ($resp == 'n') {
                return 1;
            }
        }

        $this->info('check all imports: check:imports -w');
        $status = $this->call('check:imports', [
            '-w'
        ]);
        if ($status !== 0) {
            $resp = $this->choice(
                "we have error! do you want continue?",
                [
                    'y' => 'yes',
                    'n' => 'no',
                ]
            );

            if ($resp == 'n') {
                return 1;
            }
        }

        $this->info('run all formatters');
        $status = $this->call('code:run-formatters', [
            'fixAction' => $this->argument('fixAction'),
            'files'     => $files,
        ]);
        if ($status !== 0) {
            $resp = $this->choice(
                "we have error! do you want continue?",
                [
                    'y' => 'yes',
                    'n' => 'no',
                ]
            );

            if ($resp == 'n') {
                return 1;
            }
        }

        $this->info('run churn checker:');
        $this->call('code:churn-checker', [
            'files' => $files,
        ]);

        // $this->info('run php-metrix generatror');
        // $this->call('run:php-metrix');

        $this->info('success');
    }
}
