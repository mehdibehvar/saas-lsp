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

namespace App\Core\BPMS\Http\Controllers\API;

use App\Core\BPMS\DTOs\ManualDispatchDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Http\Requests\WorkflowFormRequest;
use App\Core\BPMS\Http\Resources\API\V1\WorkflowResource;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Services\CreateTask;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\BPMS\Services\DistributionTask\TaskDispatcher;
use App\Core\BPMS\Services\OwnerFinder\Exceptions\OwnerFinderException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Log;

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

    public function store(
        Workflow $workflow,
        WorkflowFormRequest $request,
        CreateTask $createTask,
        TaskDispatcher $taskDispatcher,
        ManualDispatcher $manualDispatcher
    ) {
        try {
            $taskData = TaskMapper::requestMap($workflow, $request);
            $task = $createTask->execute(
                $taskData,
                trans('bpms::followup-messages.created_task_by_user')
            );
        } catch (DuplicateTaskException $exception) {
            return JsonResponse::unprocessableEntity(
                trans('bpms::error-messages.task_data_duplicated')
            );
        }

        try {
            $ownerId = $request->input('owner_id');
            if (is_null($ownerId)) {
                $taskDispatcher->dispatch($task);
            } else {
                $manualDispatcher->dispatch(
                    new ManualDispatchDTO(
                        task: $task,
                        owners: [$ownerId],
                        ownerSelector: OwnerSelectorMap::Random,
                        datetimeSelector: DatetimeSelectorMap::MostIdle,
                        pinned: true,
                        ignoreFixCallConflict: true,
                    )
                );
            }
        } catch (DispatchException $exception) {
            Log::error($exception->getMessage(), compact('exception'));
        } catch (OwnerFinderException $exception) {
            try {
                $taskDispatcher->dispatch($task);
            } catch (DispatchException $exception) {
                Log::error($exception->getMessage(), compact('exception'));
            }
        }

        $task->refresh();
        event(new CreatedTask($task));

        return JsonResponse::success(
            trans('bpms::success-messages.consultation_request_successfully_registered'),
            [
                'next_followup_date' => $task->next_followup_date?->format('Y-m-d H:i:s'),
                'owner'              => $task->owner?->display_name,
            ]
        );
    }
}
