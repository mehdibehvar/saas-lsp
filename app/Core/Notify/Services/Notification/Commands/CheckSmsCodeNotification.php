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

namespace App\Core\Notify\Services\Notification\Commands;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\General\Utilities\StringUtility;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\SmsCode;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Repositories\SmsCodeRepository;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;

class CheckSmsCodeNotification extends Command
{
    protected $signature = 'notification:check-sms-code';

    protected $description = 'Check received sms code to create crm tasks';

    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly SmsCodeRepository $smsCodeRepository,
        private readonly WorkflowRepository $workflowRepository,
        private readonly TaskRepository $taskRepository,
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Starting ...');

        $workflow = $this->workflowRepository->where('type', WorkflowType::Sale)->first();

        if (null === $workflow) {
            $this->error('Workflow not found!');

            return CommandAlias::FAILURE;
        }

        try {
            $context  = sms_provider();
            $messages = $context->latestUnseenReceived();
            $bar      = $this->output->createProgressBar(\count($messages));

            foreach ($messages as $message) {
                $this->processMessage($message, $workflow, $bar);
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

    private function processMessage($message, $workflow, $bar): void
    {
        $code = $this->extractCode($message['message']);
        if ('' === $code) {
            $bar->advance();

            return;
        }

        $smsCode = $this->smsCodeRepository->where('code', $code)->first();
        if (null === $smsCode) {
            $bar->advance();

            return;
        }

        $this->processSmsCode($smsCode, $message, $workflow, $bar);
    }

    private function extractCode($message): null|array|string
    {
        return preg_replace('/[^0-9]/', '', number_to_en($message));
    }

    private function processSmsCode($smsCode, $message, $workflow, $bar): void
    {
        $smsCode->increment('received_count');

        if ('create_task' === $smsCode->target_event) {
            $this->generateTask($smsCode, $message, $workflow);
        }

        $bar->advance();
    }

    private function generateTask(SmsCode $smsCode, array $message, Workflow $workflow): void
    {
        $mobile = StringUtility::transformMobile($message['sender']);
        // Check Duplicate code in Tasks
        $prevTask = $this->taskRepository
            ->where('mobile', 'like', '%' . $mobile . '%')
            ->where('entity_type', $smsCode->entity_type)
            ->where('entity_id', $smsCode->entity_id)
            ->first()
        ;

        if (null !== $prevTask) {
            $this->send($mobile, 'Duplicate SMS Code', setting('duplicate_reply_sms_code_text'));

            return;
        }

        // Create Task
        $taskData              = new TaskDTO('', $mobile);
        $taskData->entityType  = $smsCode->entity_type;
        $taskData->entityId    = $smsCode->entity_id;
        $taskData->description = sprintf(
            'این تسک در تاریخ %s به دلیل مطابقت پیدا کردن با اس ام اس کد %s بصورت خودکار توسط سیستم ثبت شد.',
            nice_date(now(), '%d %B Y ساعت H:i'),
            $smsCode->code
        );
        $taskData->variableValues = [
            'source' => 'sms-code',
        ];
        $dataPayload       = new TaskPayloadObject("notification_sms_codes:{$smsCode->id}");
        $taskData->payload = $dataPayload->addItem('notification_sms_code_id', $smsCode->id);

        $user = $this->userRepository
            ->where('mobile', '%' . $mobile . '%', 'like')
            ->first()
        ;

        if (null !== $user) {
            $taskData->email  = $user->email;
            $taskData->userId = $user->id;
        }

        $task = resolve(TaskManager::class)
            ->prepare($workflow, $taskData)
        ;
        $task->save();
        event(new CreatedTask($task));
        AutomaticTaskDispatcher::dispatch($task);

        if (null !== $smsCode->reply_text) {
            $this->send($mobile, 'Check Sms Code Reply', $smsCode->reply_text);
        }
    }

    private function send(string $mobile, string $title, string $text): void
    {
        $inputs = [
            NotificationChannel::SMS->value => $mobile,
        ];
        $content = (new NotificationContent([NotificationChannel::SMS->value], $title))
            ->setSmsContent($text)
        ;
        $notifyData = (new NotificationRecipientDto($content, $inputs));
        AnonymousNotification::send($notifyData);
    }
}
