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

namespace App\Core\BPMS\Actions;

use App\Core\AutoAction\Contracts\Action;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Services\CreateTask as CreateTaskService;
use App\Core\BPMS\Services\DistributionTask\TaskDispatcher;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\EventActorExtractor;
use App\Core\General\Services\BusinessEvent\EventEntityExtractor;
use App\Models\BaseModel;
use Illuminate\Support\Facades\Log;

class CreateTaskAction implements Action
{
    public function __construct(
        private readonly TaskDispatcher $taskDispatcher,
        private readonly CreateTaskService $createTask
    ) {
    }

    public function handle(BusinessEvent $event, ?BaseModel $actionEntity = null): void
    {
        if (!$actionEntity instanceof WorkflowState) {
            return;
        }
        $eventEntity = EventEntityExtractor::getEntity($event);
        $actor       = EventActorExtractor::getActor($event);
        if (null === $actor) {
            return;
        }
        $taskData = new TaskDTO(
            workflow: $actionEntity->workflow,
            mobile    : $actor->mobile,
            fullName  : $actor->display_name,
        );
        $taskData->stateId     = $actionEntity->id;
        $taskData->entityType  = $eventEntity->getMorphClass();
        $taskData->entityId    = $eventEntity->getKey();
        $taskData->creator     = $actor;
        $taskData->email       = $actor->email;
        $taskData->sourceTitle = 'اقدامات اتوماتیک';

        try {
            $task = $this->createTask->execute(
                $taskData,
                trans(
                    'bpms::followup-messages.automatic_created_task'
                )
            );
            $this->taskDispatcher->dispatch($task);
            $task->refresh();
            event(new CreatedTask($task, $actor));
        } catch (\RuntimeException $exception) {
            Log::error($exception->getMessage(), compact('exception'));
        }
    }
}
