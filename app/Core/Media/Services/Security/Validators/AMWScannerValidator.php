<?php

declare(strict_types = 1);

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

namespace App\Core\Media\Services\Security\Validators;

use AMWScan\Scanner;
use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Exceptions\MediaSecurityExceptions;
use App\Core\Media\Services\Contracts\Security\Validators\AMWScannerValidatorService;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;

class AMWScannerValidator implements AMWScannerValidatorService
{
    /**
     * Check if file is uploaded, if not throw exception.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO, array $options = []): void
    {
        $logPath = $this->getLoggerPath();
        $date    = Carbon::now()->format('Y-m-d');

        $scanner = new Scanner();
        $scanner = $scanner->setPathScan($fileSecurityDTO->getTmpFilePath());

        if (config('amwscanner.logs.enable')) {
            $scanner->enableLogs()
                ->setPathLogs("{$logPath}/amwscanner-{$date}.log")
            ;
        }
        $report = $scanner->run($options);

        if (\count($report->removed)) {
            throw new MediaSecurityExceptions('File is not safe', Response::HTTP_FORBIDDEN);
        }
    }

    private function getLoggerPath()
    {
        $path = config('amwscanner.logs.path');
        if (!file_exists($path)) {
            mkdir($path, 0o777, true);
        }

        return $path;
    }
}
