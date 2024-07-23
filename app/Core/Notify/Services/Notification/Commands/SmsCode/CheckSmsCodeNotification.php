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

namespace App\Core\Notify\Services\Notification\Commands\SmsCode;

use App\Core\BPMS\Enums\WorkflowType;
use App\Core\Notify\Strategies\Sms\SmsContext;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;

class CheckSmsCodeNotification extends Command
{
    protected $signature = 'notification:check-sms-code';
    protected $description = 'Check received sms code to create crm tasks';

    public function __construct(
        private readonly SmsCodeRepositoryService $repositoryService
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Starting ...');

        $workflow = $this->repositoryService
            ->getWorkflowRepository()
            ->where('type', WorkflowType::Sale)->first();

        if ($workflow === null) {
            $this->error('Workflow not found!');

            return CommandAlias::FAILURE;
        }

        try {
            $context = resolve(SmsContext::class);
            $newMessages = $context->latestUnseenReceived();
            $latestMessage = $context->latestReceived();
            $bar = $this->output->createProgressBar(\count($newMessages) + count($latestMessage));

            $messageProcessor = resolve(MessageProcessor::class, ['workflow' => $workflow, 'bar' => $bar]);

            foreach ($newMessages as $message) {
                $messageProcessor->process($message);
            }

            $messageProcessor->disableDuplicateMsg();
            foreach ($latestMessage as $message) {
                $messageProcessor->process($message);
            }

            $bar->finish();
            $this->newLine();
            $this->info('DONE!');

            return CommandAlias::SUCCESS;
        } catch (\Exception $e) {
            $this->error($e->getMessage());

            return CommandAlias::FAILURE;
        }
    }
}

