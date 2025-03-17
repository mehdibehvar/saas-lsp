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

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Exceptions\WorkflowException;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\CreateTask;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\BPMS\Services\DistributionTask\TaskDispatcher;
use App\Core\Notify\Entities\ReceivedSms;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Core\Notify\Services\SmsCode\Contracts\SmsCodeHandler;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Log;

class CreateTaskAfterReceivedSmsCode implements SmsCodeHandler
{
    public function __construct(
        private readonly WorkflowRepository $workflowRepository,
        private readonly CreateTask         $createTask,
        private readonly TaskDispatcher     $taskDispatcher,
        private readonly NewSmsCodeReceived $event,
    ) {
    }

    public function handle(
        SmsCodeConfig $smsCodeConfig,
        ReceivedSms   $receivedSms,
        ?User         $sender,
    ): void {
        if (! $this->isNeeded($smsCodeConfig)) {
            return;
        }

        $taskData = $this->getTaskData($sender, $receivedSms, $smsCodeConfig);

        try {
            $task = $this->createTask->execute(
                $taskData,
                trans(
                    'bpms::followup-messages.created_task_for_sms_code',
                    [
                        'codeId' => $smsCodeConfig->id,
                        'receptor' => $receivedSms->receptor
                    ]
                )
            );
            event(new CreatedTask($task));
            $this->taskDispatcher->dispatch($task);
        } catch (DispatchException|DuplicateTaskException $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return;
        }
    }

    private function getSaleWorkflow(): Workflow
    {
        $workflow = $this->workflowRepository
            ->newQuery()
            ->where('type', WorkflowType::SALES)
            ->first();

        if (null === $workflow) {
            throw WorkflowException::notFound();
        }

        return $workflow;
    }

    private function getTaskData(
        ?User         $user,
        ReceivedSms   $receivedSms,
        SmsCodeConfig $smsCodeConfig
    ): TaskDTO {
        $taskData = new TaskDTO(
            workflow: $this->getSaleWorkflow(),
            mobile  : $receivedSms->sender,
            fullName: $user?->full_name ?? '',
        );
        $taskData->userId = $user?->id;
        $taskData->email = $user?->email;
        $taskData->entityType = $smsCodeConfig->entity_type;
        $taskData->entityId = $smsCodeConfig->entity_id;
        $taskData->description = trans('bpms::followup-messages.sms_code_task_description', [
            'date' => nice_date(now(), '%d %B Y ساعت H:i'),
            'code' => $smsCodeConfig->code,
        ]);
        $taskData->sourceTitle = 'کد پیامکی';
        $taskData->sourceType = $smsCodeConfig->getMorphClass();
        $taskData->sourceId = $smsCodeConfig->id;

        return $taskData;
    }

    private function isNeeded(SmsCodeConfig $smsCodeConfig): bool
    {
        return SmsCodeTargetEvent::CreateTask === $smsCodeConfig->target_event;
    }
}
