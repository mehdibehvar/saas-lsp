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

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Http\Responses\WorkflowStateResponses;
use App\Core\BPMS\Mappers\StateMapper;
use App\Core\BPMS\Services\CreateState;
use App\Core\BPMS\Services\UpdateState;
use App\Core\BPMS\Validators\CreateStateRequest;
use App\Core\BPMS\Validators\UpdateStateRequest;
use App\Core\Comment\Events\CommentCreated;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventUtility;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Events\UserRegistered;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Http\Request;

class WorkflowStateController
{
    public function create(
        CreateStateRequest $request,
        Workflow $workflow,
        CreateState $createState
    ) {
        $statData = StateMapper::requestMap($workflow, $request);
        $createState->execute($statData);

        return WorkflowStateResponses::stored($workflow);
    }

    public function update(
        UpdateStateRequest $request,
        Workflow $workflow,
        WorkflowState $state,
        UpdateState $updateState
    ) {
        $statData = StateMapper::requestMap($workflow, $request);
        $updateState->execute($state, $statData);

        return WorkflowStateResponses::stored($workflow);
    }

    public function delete(Workflow $workflow, WorkflowState $state)
    {
        $state->delete();

        return WorkflowStateResponses::deleted($workflow);
    }

    public function toggle(Workflow $workflow, WorkflowState $state)
    {
        $state->is_active = !$state->is_active;
        $state->save();

        return WorkflowStateResponses::stored($workflow);
    }

    public function updateActionForm(WorkflowState $state, Request $request)
    {
        $workflow            = $state->workflow;
        $workflowStateEvents = Event::query()
            ->whereIn('event', [
                UserRegistered::class, TopicCreated::class, CommentCreated::class,
                EnrolledHLMSCourse::class, EnrolledLMSProduct::class,
            ])
            ->pluck('name_fa', 'id')->toArray()
        ;

        $event = Event::query()->find($request->get('event'));
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = ActionConditions::getEventConditions($event);
        $targetUsers= TargetUsers::getEventTargetUsers($event);
        $html       = WebResponse::viewRender(
            'modules.bpms.workflow.partials._action-form',
            compact('state', 'event', 'workflowStateEvents', 'targetUsers', 'conditions', 'workflow')
        );

        return JsonResponse::success('', [
            'html' => $html,
        ]);
    }
}
