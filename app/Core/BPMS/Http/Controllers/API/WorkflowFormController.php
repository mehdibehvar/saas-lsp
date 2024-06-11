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

namespace App\Core\BPMS\Http\Controllers\API;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Http\Resources\API\V1\WorkflowResource;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\BPMS\Validators\WorkflowFormValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class WorkflowFormController
{
    public function prepareForm(Workflow $workflow)
    {
        $workflow->load([
            'variables' => static function ($query): void {
                $query->where('display_in_client_form', '=', true);
            },
        ]);

        return WorkflowResource::make($workflow);
    }

    public function store(Workflow $workflow, Request $request, Task $task)
    {
        $validator = WorkflowFormValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $mobile = (string) $validator->get('mobile');
        $user   = TaskUtility::findUser(
            $mobile,
            $validator->get('email'),
        );
        $taskData                 = new TaskDTO($validator->get('full_name'), $mobile);
        $taskData->email          = $validator->get('email');
        $taskData->userId         = $user?->id;
        $taskData->entityType     = $validator->get('entity_type');
        $taskData->entityId       = $validator->get('entity_id');
        $taskData->variableValues = $validator->get('variable_values');
        $taskData->description    = html_anti_xss($validator->get('description', ''));
        $taskData->payload = new TaskPayloadObject(
            $validator->get('source', 'فرم مشاوره محصولات آموزشی'),
            $validator->get('time2call')
        );

        $task = resolve(TaskManager::class)
            ->prepare($workflow, $taskData, $task);
        $task->save();
        event(new CreatedTask($task));
        AutomaticTaskDispatcher::dispatch($task);
        $task = $task->fresh();

        return JsonResponse::success(
            'درخواست مشاوره شما با موفقیت ثبت شد.',
            [
                'next_followup_date' => $task->next_followup_date?->format('Y-m-d H:i:s'),
                'owner'              => $task->owner?->display_name,
            ]
        );
    }
}
