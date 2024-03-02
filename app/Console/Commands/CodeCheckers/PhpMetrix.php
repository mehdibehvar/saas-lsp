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

final class PhpMetrix extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:php-metrix';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all phpmetrix';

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
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $baseTemplate = "'<h1>LSP app php-metrix</h1><hr/><hr/>'";
        // @mkdir(public_path('status/metrix'), 0775, true);
        // file_put_contents(public_path('status/metrix/index.html'), $baseTemplate);
        $command = ['echo', $baseTemplate, ' > ', public_path('status/metrix/index.html')];
        $process = new Process($command, null, null, null, 1000000000000);
        $process->run();
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        foreach ($this->getAllSubDirectories(base_path('app/'), '/') as $dir) {
            $dirTitle   = str_replace(base_path(), '', $dir);
            $publicURL  = url('status/metrix' . str_replace(base_path(), '', $dir) . 'all/index.html');
            $publicPath = public_path('status/metrix' . str_replace(base_path(), '', $dir));
            $command1   = ['mkdir', '-p', $publicPath . 'all'];
            $command2   = ['mkdir', '-p', $publicPath . 'classes'];

            $process = new Process($command1, null, null, null, 1000000000000);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            $process = new Process($command2, null, null, null, 1000000000000);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            $command = ['php', base_path('vendor/bin/phpmetrics'), '--report-html=' . $publicPath . 'all', $dir];
            $process = new Process($command, null, null, null, 1000000000000);
            $process->run();
            if (!$process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            $linkTemplate = "'<ol><a href=\"{$publicURL}\">{$dirTitle}</a></ol>'";
            $command      = ['echo', $linkTemplate, ' >> ', public_path('status/metrix/index.html')];
            $process      = new Process($command, null, null, null, 1000000000000);
            $process->run();
            if (!$process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }
        }
    }

    /**
     * get all directories function.
     *
     * @return string[] of directories name
     */
    private function getAllSubDirectories(string $directory, string $directory_seperator): array
    {
        $dirs = array_map(function ($item) use ($directory_seperator) {
            if (\strlen($item) > 1 && strpos($item, 'vendor') === false) {
                return $item . $directory_seperator;
            }
        }, array_filter(glob($directory . '*'), 'is_dir'));

        foreach ($dirs as $dir) {
            if ($dir !== null && \strlen($dir) > 1 && strpos($dir, 'vendor') === false) {
                $dirs = array_merge($dirs, $this->getAllSubDirectories($dir, $directory_seperator));
            }
        }

        return $dirs;
    }
}
