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

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\SmsCode;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Repositories\SmsCodeRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use App\Core\Notify\Strategies\Sms\KavenegarStrategy;
use App\Core\Notify\Strategies\Sms\SmsContext;
use App\Core\Notify\Strategies\Sms\SmsIrStrategy;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;

class CheckSmsCodeBMPSCommand extends Command
{
    protected $signature = 'bpms:check-sms-code';

    protected $description = 'Check received sms code to create crm tasks';

    public function __construct(private readonly UserRepository $userRepository, private readonly SmsCodeRepository $smsCodeRepository, private readonly WorkflowRepository $workflowRepository)
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $provider = config('services.sms.provider');
        $strategy = match ($provider) {
            'smsir'     => new SmsIrStrategy(),
            'kavenegar' => new KavenegarStrategy(),
            default     => throw new \Exception('Strategy not found for this sms.'),
        };
        $context = new SmsContext($strategy);

        $workflow = $this->workflowRepository
            ->where('type', WorkflowType::Sale)
            ->where('name_en', 'sale')
            ->first()
        ;

        if (null === $workflow) {
            $this->error('Workflow not found!');

            return CommandAlias::FAILURE;
        }

        $messages = $context->latestUnseenReceived();
        foreach ($messages as $message) {
            $code = preg_replace('/[^0-9]/', '', number_to_en($message->message));
            if ('' !== $code) {
                $smsCode = $this->smsCodeRepository->where('code', $code)->first();
                if (null !== $smsCode) {
                    $this->generateTask($smsCode, $message, $workflow);
                }
            }
        }

        $this->info('DONE!');
    }

    private function generateTask(SmsCode $smsCode, object $message, Workflow $workflow): void
    {
        // dd($message->sender);
        $user = $this->userRepository->where('mobile', $message->sender)->first();
        if (null === $user) {
            return;
        }

        $taskData = (new TaskDTO($user->fullname, $user->mobile))
            ->setEmail($user->email)
            ->setUserId($user->id)
            ->setEntityType($smsCode->entity_type)
            ->setEntityId($smsCode->entity_id)
            ->setDescription('توضیحات تسک')
            ->setVariableValues([
                'source' => 'sms',
            ])
            ->setPayload([
                'timeToCall' => null,
                'source'     => 'sms-code:' . $smsCode->code,
            ])
        ;

        $task = new Task();
        $task->prepareTask($workflow, $taskData)->save();
        event(new CreatedTask($task));
        AutomaticTaskDispatcher::dispatch($task);
    }
}
