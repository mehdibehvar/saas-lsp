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
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CodeCleanAndMetric extends Command
{
    protected $signature = 'code:run-all-checkers-linters {for=diff} {path=./} {fixAction=with-fix}';

    protected $description = 'Run linters, formatter, and PHP metrics generator';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $files = $this->getFilesToCheck();

        if (count($files) === 0) {
            $this->error('No files found to check! You can change your command arguments.');

            return;
        }

        $this->info(count($files).' file(s) found to check...');
        $this->runLinters($files);
        $this->runModelMethodChecker($files);
        $this->checkImports();
        $this->runFormatters($files);
        $this->runChurnChecker($files);

        $this->info('success');
    }

    private function getFilesToCheck(): array
    {
        $files = [];

        switch ($this->argument('for')) {
            case 'diff':
                $files = $this->getDiffFiles();
                break;
            case 'path':
                $files = $this->getFilesFromPath($this->argument('path'));
                break;
            case (Str::startsWith($this->argument('for'), 'lastcommit')):
                $headCnt = $this->getCommitOrMergeCount('lastcommit');
                $files = $this->getFilesFromCommitDiff($headCnt);
                break;
            case (Str::startsWith($this->argument('for'), 'lastmerge')):
                $headCnt = $this->getCommitOrMergeCount('lastmerge');
                $files = $this->getFilesFromMergeDiff($headCnt);
                break;
        }

        return $this->filterValidPhpFiles($files);
    }

    private function getDiffFiles(): array
    {
        exec('git config --global --add safe.directory '.base_path());
        exec('git status --porcelain | sed s/^...//', $output);
        if (count($output) === 0) {
            exec('git diff --name-only HEAD HEAD~1', $output);
        }
        exec('git ls-files -d', $deletedFiles);

        return array_diff($output, $deletedFiles);
    }

    private function getFilesFromPath(string $path): array
    {
        $absolutePath = ! str_contains($path, base_path()) ? base_path($path) : $path;
        if (is_file($absolutePath)) {
            return [$absolutePath];
        }

        $rii = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($absolutePath)
        );
        $files = [];
        foreach ($rii as $file) {
            if ($file->isDir() || $file->getExtension() !== 'php') {
                continue;
            }
            $files[] = $file->getPathname();
        }

        return $files;
    }

    private function getCommitOrMergeCount(string $type): int
    {
        $count = explode($type, $this->argument('for'))[1] ?? 1;

        return max(1, (int) $count);
    }

    private function getFilesFromCommitDiff(int $headCnt): array
    {
        exec('git diff --name-only HEAD HEAD~'.$headCnt, $output);
        exec('git ls-files -d', $deletedFiles);

        return array_diff($output, $deletedFiles);
    }

    private function getFilesFromMergeDiff(int $headCnt): array
    {
        exec(
            'git diff --name-only HEAD $(git log --pretty=format:"%H" --merges -n '.$headCnt.')',
            $output
        );
        exec('git ls-files -d', $deletedFiles);

        return array_diff($output, $deletedFiles);
    }

    private function filterValidPhpFiles(array $files): array
    {
        return array_filter($files, function ($file) {
            if (! file_exists($file) || is_dir($file)) {
                return false;
            }
            if (Str::is('*.php', $file) === false) {
                return false;
            }
            if (str_contains($file, 'Console/Commands/CodeCheckers')
                || str_contains($file, 'ecs.php')
                || str_starts_with($file, 'standards/')) {
                return false;
            }

            return true;
        });
    }

    private function runLinters(array $files): void
    {
        $this->info('run all linters');
        $status = $this->call('code:run-linters', [
            'fixAction' => $this->argument('fixAction'),
            'files' => $files,
        ]);
        $this->handleCommandStatus($status);
    }

    private function runModelMethodChecker(array $files): void
    {
        $this->info('check model if exists: model-method:checker');
        $status = $this->call('model-method:checker', [
            'files' => $files,
        ]);
        $this->handleCommandStatus($status);
    }

    private function checkImports(): void
    {
        $this->info('check all imports: check:imports -w');
        $status = $this->call('check:imports', ['-w']);
        $this->handleCommandStatus($status);
    }

    private function runFormatters(array $files): void
    {
        $this->info('run all formatters');
        $status = $this->call('code:run-formatters', [
            'fixAction' => $this->argument('fixAction'),
            'files' => $files,
        ]);
        $this->handleCommandStatus($status);
    }

    private function runChurnChecker(array $files): void
    {
        $this->info('run churn checker:');
        $this->call('code:churn-checker', ['files' => $files]);
    }

    private function handleCommandStatus(int $status): void
    {
        if ($status === 0) {
            return;
        }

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
