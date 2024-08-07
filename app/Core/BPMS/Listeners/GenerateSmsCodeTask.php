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
use App\Core\Notify\Repositories\ReceivedSmsRepository;
use App\Core\Notify\Repositories\SmsCodeConfigRepository;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class GenerateSmsCodeTask implements ShouldQueue
{
    public function __construct(
        private readonly SmsCodeConfigRepository $smsCodeRepository,
        private readonly ReceivedSmsRepository $receivedSmsRepo,
        private readonly UserRepository $userRepository,
        private readonly WorkflowRepository $workflowRepository,
        private readonly CreateTask $createTask,
        private readonly TaskDispatcher $taskDispatcher,
    ) {
    }

    public function handle(NewSmsCodeReceived $event): void
    {
        /** @var SmsCodeConfig $smsCodeConfig */
        $smsCodeConfig = $this->smsCodeRepository
            ->newQuery()
            ->find($event->smsCodeConfigId)
        ;

        /** @var ReceivedSms $receivedSms */
        $receivedSms = $this->receivedSmsRepo
            ->newQuery()
            ->find($event->receivedSmsId)
        ;
        if (null === $smsCodeConfig || null === $receivedSms) {
            Log::error('Sms code config or received sms not found! in GenerateSmsCodeTask');

            return;
        }

        if (SmsCodeTargetEvent::CreateTask !== $smsCodeConfig->target_event) {
            return;
        }

        /** @var User $user */
        $user = $this->userRepository
            ->newQuery()
            ->findByMobile($receivedSms->sender)
        ;
        $taskData = $this->getTaskData($user, $receivedSms, $smsCodeConfig);

        try {
            $task = $this->createTask->execute($taskData);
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
            ->where('type', WorkflowType::Sale)
            ->first()
        ;

        if (null === $workflow) {
            throw WorkflowException::notFound();
        }

        return $workflow;
    }

    public function getTaskData(
        ?User $user,
        ReceivedSms $receivedSms,
        SmsCodeConfig $smsCodeConfig
    ): TaskDTO {
        $taskData = new TaskDTO(
            workflow: $this->getSaleWorkflow(),
            fullName: $user?->full_name ?? '',
            mobile  : $receivedSms->sender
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
}
