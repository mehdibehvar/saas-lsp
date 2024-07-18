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

namespace App\Core\Notify\Services\Notification\Commands\SmsCode;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\General\Utilities\StringUtility;
use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\SmsCode;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Log;
use Sentry\Laravel\Integration;
use Symfony\Component\Console\Helper\ProgressBar;

class SmsCodeProcessor
{
    private bool $sendDuplicateMsgResponse = true;

    public function __construct(
        private readonly SmsCodeRepositoryService $repositoryService,
        private readonly Workflow $workflow,
        private readonly ProgressBar $bar
    ) {
    }

    public function process(SmsCode $smsCode, array $message): void
    {
        $smsCode->increment('received_count');

        if (SmsCodeTargetEvent::CreateTask === $smsCode->target_event) {
            try {
                $this->generateTask($smsCode, $message, $this->workflow);
            } catch (\Exception $error) {
                //TODO: must integrate this code in one service
                //TODO: remove duplicate in error handler
                Log::error(
                    $error->getMessage(),
                    $error->getTrace()
                );

                if (app()->runningInConsole()) {
                    Integration::captureUnhandledException($error);
                } else {
                    dispatch(function () use ($error): void {
                        Integration::captureUnhandledException($error);
                    })->afterResponse();
                }
            }
        }

        $this->bar->advance();
    }

    public function disableDuplicateMsg(): self
    {
        $this->sendDuplicateMsgResponse = false;

        return $this;
    }

    private function generateTask(SmsCode $smsCode, array $message, Workflow $workflow): void
    {
        $mobile   = StringUtility::transformMobile($message['sender']);
        $prevTask = $this->repositoryService->getTaskRepository()
            ->where('mobile', $mobile)
            ->where('entity_type', $smsCode->entity_type)
            ->where('entity_id', $smsCode->entity_id)
            ->first()
        ;

        $user = $this->repositoryService->getUserRepository()
            ->where('mobile', 'like', '%' . $mobile . '%')
            ->first()
        ;

        if (null !== $prevTask) {
            if ($this->sendDuplicateMsgResponse) {
                $this->send($mobile, 'Duplicate SMS Code', setting('duplicate_reply_sms_code_text'), $user);
            }

            return;
        }

        $fullName              = null !== $user ? $user->full_name : '';
        $taskData              = new TaskDTO($fullName, $mobile);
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

        if (null !== $user) {
            $taskData->email  = $user->email;
            $taskData->userId = $user->id;
        }

        $task = resolve(TaskManager::class)->prepare($workflow, $taskData);
        $task->save();
        event(new CreatedTask($task));
        AutomaticTaskDispatcher::dispatch($task);

        if (null !== $smsCode->reply_text) {
            $this->send($mobile, 'Check Sms Code Reply', $smsCode->reply_text, $user);
        }
    }

    private function send(string $mobile, string $title, string $text, $user): void
    {
        $inputs = [
            NotificationChannel::SMS->value => $mobile,
        ];
        $text = TextVariableInjector::inject([
            '#user.full_name#' => static fn(User $user) => $user->full_name,
        ], $user, $text);

        $content    = (new NotificationContent([NotificationChannel::SMS->value], $title))->setSmsContent($text);
        $notifyData = (new NotificationRecipientDto($content, $inputs));
        AnonymousNotification::send($notifyData);
    }
}
