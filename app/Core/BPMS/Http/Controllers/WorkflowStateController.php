<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Validators\WorkflowStateValidator;
use App\Core\Comment\Events\CommentCreated;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Events\UserRegistered;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\Support\Events\TopicCreated;
use Illuminate\Http\Request;

class WorkflowStateController
{
    public function createOrUpdate(Request $request, Workflow $workflow, WorkflowState $state)
    {
        $validator = WorkflowStateValidator::validateOrFail($request->all());
        $data = $validator->only([
            'name_fa', 'name_en', 'position',
            'color', 'docs', 'max_duration',
            'allowed_owners', 'is_active',
        ]);

        $state->workflow_id = $workflow->id;
        $state->name_fa = $data['name_fa'];
        $state->name_en = $data['name_en'];
        $state->position = $data['position'];
        $state->payload = ['color' => $data['color']];
        $state->docs = $data['docs'];
        $state->max_duration = $data['max_duration'] * 3600;
        $state->allowed_owners = $data['allowed_owners'];
        $state->is_active = isset($data['is_active']);
        $state->order = $state->nextOrder();
        $state->save();

        return JsonResponse::success(
            'ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])]
        );
    }

    public function delete(Workflow $workflow, WorkflowState $state)
    {
        $state->delete();

        return JsonResponse::success(
            'حذف شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])]
        );
    }

    public function toggle(Workflow $workflow, WorkflowState $state)
    {
        $state->is_active = !$state->is_active;
        $state->save();

        return JsonResponse::success('ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])]
        );
    }

    public function updateActionForm(WorkflowState $state, Request $request)
    {
        $workflow = $state->workflow;
        $workflowStateEvents = Event::query()
            ->whereIn('event', [
                UserRegistered::class, TopicCreated::class, CommentCreated::class,
                EnrolledHLMSCourse::class, EnrolledLMSProduct::class,
            ])
            ->pluck('name_fa', 'id')->toArray();

        $event = Event::query()->find($request->get('event'));
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = BusinessEventUtil::getConditions($event);
        $columns = $event->payload['columns'] ?? [];
        $html = WebResponse::viewRender(
            'modules.bpms.workflow.partials._action-form',
            compact('state', 'event', 'workflowStateEvents', 'columns', 'conditions', 'workflow')
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}
