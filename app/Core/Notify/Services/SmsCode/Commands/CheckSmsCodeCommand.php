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

namespace App\Core\Notify\Services\SmsCode\Commands;

use App\Core\General\Utilities\StringUtility;
use App\Core\Notify\Services\SmsCode\DTO\ReceivedSmsDTO;
use App\Core\Notify\Services\SmsCode\MessageReceiver;
use App\Core\Notify\Services\SmsCode\ReceivedMessageHandler;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Symfony\Component\Console\Helper\ProgressBar;

class CheckSmsCodeCommand extends Command
{
    protected $signature = 'notification:check-sms-code {wur=false}';

    protected $description = 'Check received sms code to create crm tasks';

    public function __construct(
        private readonly MessageReceiver        $messageReceiver,
        private readonly ReceivedMessageHandler $messageHandler,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Starting ...');
        $withoutUserResponse = $this->argument('wur');
        if ('true' === $withoutUserResponse) {
            $this->messageHandler->withoutUserResponse();
        }

        try {
            $messages = $this->messageReceiver->read();
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            $this->error('The SmsCode service is not responsible');

            return CommandAlias::FAILURE;
        }

        $progressBar = $this->startProgressBar(\count($messages));

        foreach ($messages as $messageData) {
            if (!$this->isValidMessageData($messageData)) {
                $progressBar->advance();

                continue;
            }
            $message = $this->getReceivedSmsDTO($messageData);
            $this->messageHandler->handle($message);
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();
        $this->info('DONE!');

        return CommandAlias::SUCCESS;
    }

    private function startProgressBar(int $itemCount): ProgressBar
    {
        return $this->output->createProgressBar($itemCount);
    }

    private function getReceivedSmsDTO(array $messageData): ReceivedSmsDTO
    {
        return new ReceivedSmsDTO(
            $messageData['message'],
            StringUtility::transformMobile($messageData['sender']),
            $messageData['date'],
            $messageData['receptor'] ?? null,
        );
    }

    private function isValidMessageData(array $messageData): bool
    {
        return !empty($messageData['message'])
            && !empty($messageData['sender'])
            && !empty($messageData['date']);
    }
}
