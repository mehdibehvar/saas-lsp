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

namespace App\Core\Notify\Services\Notification\Commands\SmsCode;

use App\Core\BPMS\Entities\Workflow;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;

class MessageProcessor
{
    public function __construct(
        private readonly SmsCodeRepositoryService $repositoryService,
        private readonly Command $command,
        private readonly Workflow $workflow,
        private readonly ProgressBar $bar
    ) {
    }

    public function process($message): void
    {
        $code = $this->extractCode($message['message']);
        if ('' === $code) {
            $this->bar->advance();

            return;
        }

        $smsCode = $this->repositoryService->getSmsCodeRepository()->where('code', $code)->first();
        if (null === $smsCode) {
            $this->bar->advance();

            return;
        }

        $smsCodeProcessor = new SmsCodeProcessor($this->repositoryService, $this->command, $this->workflow, $this->bar);
        $smsCodeProcessor->process($smsCode, $message);
    }

    private function extractCode(string $message): ?string
    {
        return preg_replace('/[^0-9]/', '', number_to_en(trim($message)));
    }
}
